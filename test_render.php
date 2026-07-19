<?php
require __DIR__."/vendor/autoload.php";
$app = require_once __DIR__."/bootstrap/app.php";
$app->make("Illuminate\Contracts\Console\Kernel")->bootstrap();

try {
    $autor = \App\Models\Autor::has("libros")->first();
    if (!$autor) {
        echo "No author with books found.\n";
        exit;
    }
    
    echo "Autor: " . $autor->nombre . "\n";
    echo "Libros count in DB: " . $autor->libros()->count() . "\n";
    
    $libros = $autor->libros()->with("categoria")->orderBy("titulo")->paginate(10);
    echo "Libros count in pagination: " . $libros->count() . "\n";
    
    $html = view("autores.show", compact("autor", "libros"))->render();
    echo "View rendered successfully. Length: " . strlen($html) . "\n";
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

