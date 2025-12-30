<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<h1 class="text-center mb-4 text-warning"><i class="fas fa-star"></i> Submit Review</h1>
<form method="POST" action="index.php?page=customer/review" class="card p-4 shadow">
    <div class="mb-3">
        <label for="product_id" class="form-label text-warning">Product ID</label>
        <input type="number" class="form-control" id="product_id" name="product_id" required>
    </div>
    <div class="mb-3">
        <label for="rating" class="form-label text-warning">Rating (1-5)</label>
        <div class="rating-stars">
            <input type="radio" name="rating" value="1" id="star1"><label for="star1">★</label>
            <input type="radio" name="rating" value="2" id="star2"><label for="star2">★</label>
            <input type="radio" name="rating" value="3" id="star3"><label for="star3">★</label>
            <input type="radio" name="rating" value="4" id="star4"><label for="star4">★</label>
            <input type="radio" name="rating" value="5" id="star5"><label for="star5">★</label>
        </div>
    </div>
    <div class="mb-3">
        <label for="comment" class="form-label text-warning">Comment</label>
        <textarea class="form-control" id="comment" name="comment" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Review</button>
</form>
<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>