<?php

namespace App\Core;

use Exception;
use ReflectionClass;
use ReflectionMethod;

use function count;

class Router
{
    private const string ARGUMENT_INVALID = "@{([^{}]*?[^A-Za-z][^{}]*?)}@";
    private const string ARGUMENT_FIND = "@{([A-Za-z]+)}@";
    private const string ARGUMENT_REPLACE = "(?<$1>[^/]*)";
    private string $basePath;
    private $routes = [];

    public function __construct($basePath = "/")
    {
        $this->basePath = $basePath;
    }

    private static function join_paths(string $p1, string $p2): string
    {
        $lp1 = $p1[-1];
        $fp2 = $p2[0];
        return match (true) {
            $lp1 === '/' && $fp2 === '/' => $p1 . substr($p2, 1),
            $lp1 !== '/' && $fp2 === '/', $lp1 === '/' && $fp2 !== '/' => "$p1$p2",
            $lp1 !== '/' && $fp2 !== '/' => "$p1/$p2"
        };
    }

    private static function get_pattern(string $path): string
    {
        if (preg_match(self::ARGUMENT_INVALID, $path, $match)) {
            throw new Exception("Invalid argument: {$match[1]}");
        }
        return preg_replace(self::ARGUMENT_FIND, self::ARGUMENT_REPLACE, $path);
    }

    private static function match_arguments(string $path, ReflectionMethod $method): void
    {
        if (preg_match_all(self::ARGUMENT_FIND, $path, $args)) {
            $args = array_fill_keys(array_keys(array_flip($args[1])), true);
            if (count($args) !== $method->getNumberOfParameters()) {
                throw new Exception("Method '{$method->class}::{$method->name}' does not have same amount of arguments as provided path '$path'");
            }

            foreach ($method->getParameters() as $param) {
                $name = $param->name;

                if (!isset($args[$name])) {
                    throw new Exception("Method '{$method->class}::{$method->name} 'has argument '$name' which is not in '$path'");
                }
            }
        } else if ($method->getNumberOfParameters() !== 0) {
            throw new Exception("Method '{$method->class}::{$method->name}' has more arguments than provided path '$path'");
        }
    }

    public function register(string $controller): void
    {
        $reflection = new ReflectionClass($controller);

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            $attributes = $method->getAttributes(Route::class);

            foreach ($attributes as $attribute) {
                $methodName = $method->name;
                $route = $attribute->newInstance();

                $this->match_arguments($route->path, $method);

                $p = $this->join_paths($this->basePath, $route->path);
                $pattern = "@^{$this->get_pattern($p)}$@";
                $this->routes[$pattern][$route->http_method] = "$controller::$methodName";
            }
        }
    }

    private function fail(int $response_code, string $msg): never
    {
        http_response_code($response_code);
        exit($msg);
    }

    private function route(string $http_method, string $uri): array
    {
        foreach ($this->routes as $pattern => $methods) {
            if (preg_match($pattern, $uri, $args)) {
                if (isset($methods[$http_method])) {
                    $route = $methods[$http_method];
                    $method = ReflectionMethod::createFromMethodName($route);

                    $args = array_filter($args, fn($key) => !is_numeric($key), ARRAY_FILTER_USE_KEY);

                    return [$method, $args];
                } else {
                    $allowed = join(", ", $methods);
                    header("Allow: $allowed");
                    $this->fail(405, "");
                }
            }
        }
        $this->fail(404, "Page $uri not found");
    }

    private function dispatch(ReflectionMethod $method, array $args)
    {
        $ctrl = new $method->class;
        $method->invokeArgs($ctrl, $args);
    }

    private function setup_session()
    {
        session_start();
        if (!isset($_SESSION['liked'])) {
            $_SESSION['liked'] = [];
        }
        if (!isset($_SESSION['disliked'])) {
            $_SESSION['disliked'] = [];
        }
    }

    public function run()
    {
        $this->setup_session();

        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];

        if (!preg_match("~^[-a-zA-Z0-9_/]+$~", $uri)) {
            $this->fail(400, "Invalid page format");
        }

        [$method, $args] = $this->route($method, $uri);
        $this->dispatch($method, $args);
    }
}
