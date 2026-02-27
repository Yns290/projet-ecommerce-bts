<?php

class HomeController
{
    public function index(): void
    {
        $featuredProducts = Product::featured(6);
        $categories = Category::all();

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/home/index.php';
        require BASE_PATH . '/views/layout/footer.php';
    }
}
