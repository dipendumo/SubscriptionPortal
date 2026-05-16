<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(to right, #6a11cb, #2575fc);
        color: #fff;
    }
    .card {
        background: #fff;
        color: #000;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .card img {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        height: 200px;
        object-fit: cover;
    }
    .btn-buy {
        background: #2575fc;
        color: #fff;
    }
    .btn-buy:hover {
        background: #1a5ed8;
    }
</style>

<div class="container mt-5">
    <h2 class="text-center mb-4">Our Courses</h2>
    <div class="row">
        <?php foreach($total_products as $product): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                <?php
                    $image_src = '';
                    if (filter_var($product->image_url, FILTER_VALIDATE_URL)) {
                        // External Image URL
                        $image_src = $product->image_url;
                    } else {
                        // Local Upload
                        $image_src = base_url('uploads/products/' . $product->image_url);
                    }
                    ?>
                    <img src="<?php echo $image_src; ?>" class="card-img-top" alt="<?php echo $product->product_name; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $product->product_name; ?></h5>
                        <p class="card-text">Description: $<?php echo $product->description; ?></p>
                        <p class="card-text">Price: $<?php echo $product->price; ?></p>
                        <a href="#" class="btn btn-buy w-100">Buy Now</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
