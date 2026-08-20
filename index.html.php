<?php
$submitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $product = htmlspecialchars($_POST["product"]);
    $rating = htmlspecialchars($_POST["rating"]);
    $recommendation = htmlspecialchars($_POST["recommendation"]);
    $feedback = htmlspecialchars($_POST["feedback"]);

    $submitted = true;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Product Feedback Form</title>

<style>

/* ---------- BASIC RESET ---------- */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

/* ---------- BACKGROUND ---------- */

body {

    min-height: 100vh;

    display: flex;

    justify-content: center;

    align-items: center;

    padding: 30px;

    background:
        linear-gradient(
            135deg,
            #090979,
            #00d4ff,
            #7b2ff7
        );

}

/* ---------- MAIN CONTAINER ---------- */

.container {

    width: 100%;

    max-width: 850px;

}

/* ---------- GLASS CARD ---------- */

.card {

    padding: 40px;

    border-radius: 25px;

    background:
        rgba(255, 255, 255, 0.15);

    backdrop-filter: blur(20px);

    -webkit-backdrop-filter: blur(20px);

    border:
        1px solid rgba(255, 255, 255, 0.3);

    box-shadow:
        0 20px 50px rgba(0, 0, 0, 0.35);

    color: white;

}

/* ---------- TITLE ---------- */

h1 {

    text-align: center;

    font-size: 36px;

    margin-bottom: 10px;

}

.subtitle {

    text-align: center;

    color: #e8faff;

    margin-bottom: 30px;

    font-size: 16px;

}

/* ---------- FORM ---------- */

.form-group {

    margin-bottom: 22px;

}

label {

    display: block;

    margin-bottom: 8px;

    font-weight: bold;

}

/* ---------- INPUTS ---------- */

input,
select,
textarea {

    width: 100%;

    padding: 14px;

    border: none;

    border-radius: 12px;

    outline: none;

    font-size: 15px;

    background: white;

    color: #222;

}

input:focus,
select:focus,
textarea:focus {

    box-shadow:
        0 0 0 3px rgba(0, 212, 255, 0.5);

}

textarea {

    height: 120px;

    resize: none;

}

/* ---------- STAR RATING ---------- */

.rating {

    display: flex;

    flex-direction: row-reverse;

    justify-content: flex-end;

    gap: 8px;

}

.rating input {

    display: none;

}

.rating label {

    font-size: 38px;

    cursor: pointer;

    color: #aaa;

    transition: 0.3s;

}

.rating label:hover,
.rating label:hover ~ label,
.rating input:checked ~ label {

    color: #ffd700;

    transform: scale(1.15);

}

/* ---------- BUTTON ---------- */

button {

    width: 100%;

    padding: 15px;

    border: none;

    border-radius: 12px;

    background:
        linear-gradient(
            90deg,
            #ff00cc,
            #3333ff
        );

    color: white;

    font-size: 18px;

    font-weight: bold;

    cursor: pointer;

    transition: 0.3s;

}

button:hover {

    transform: translateY(-3px);

    box-shadow:
        0 10px 30px rgba(255, 0, 204, 0.5);

}

/* ---------- SUCCESS MESSAGE ---------- */

.success {

    margin-top: 30px;

    padding: 25px;

    border-radius: 18px;

    background:
        rgba(0, 255, 170, 0.15);

    border:
        1px solid rgba(0, 255, 170, 0.5);

}

.success h2 {

    color: #00ffae;

    margin-bottom: 18px;

}

.success p {

    margin: 10px 0;

    padding: 12px;

    border-radius: 8px;

    background:
        rgba(255, 255, 255, 0.1);

}

.stars {

    color: #ffd700;

    font-size: 20px;

}

/* ---------- MOBILE ---------- */

@media (max-width: 600px) {

    body {

        padding: 15px;

    }

    .card {

        padding: 25px;

    }

    h1 {

        font-size: 28px;

    }

}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h1>✨ Product Feedback</h1>

<p class="subtitle">
Your opinion helps us create better products.
</p>


<!-- ================= FORM ================= -->

<form method="POST">

<!-- CUSTOMER NAME -->

<div class="form-group">

<label>👤 Customer Name</label>

<input
    type="text"
    name="name"
    placeholder="Enter your name"
    required
>

</div>


<!-- EMAIL -->

<div class="form-group">

<label>📧 Email Address</label>

<input
    type="email"
    name="email"
    placeholder="Enter your email"
    required
>

</div>


<!-- PRODUCT -->

<div class="form-group">

<label>📦 Product Name</label>

<input
    type="text"
    name="product"
    placeholder="Enter product name"
    required
>

</div>


<!-- RATING -->

<div class="form-group">

<label>⭐ Rate the Product</label>

<div class="rating">

<input
    type="radio"
    id="star5"
    name="rating"
    value="5"
    required
>

<label for="star5">★</label>


<input
    type="radio"
    id="star4"
    name="rating"
    value="4"
>

<label for="star4">★</label>


<input
    type="radio"
    id="star3"
    name="rating"
    value="3"
>

<label for="star3">★</label>


<input
    type="radio"
    id="star2"
    name="rating"
    value="2"
>

<label for="star2">★</label>


<input
    type="radio"
    id="star1"
    name="rating"
    value="1"
>

<label for="star1">★</label>

</div>

</div>


<!-- RECOMMENDATION -->

<div class="form-group">

<label>💡 Would you recommend this product?</label>

<select
    name="recommendation"
    required
>

<option value="">
Select an option
</option>

<option value="Yes">
Yes, definitely!
</option>

<option value="Maybe">
Maybe
</option>

<option value="No">
No
</option>

</select>

</div>


<!-- FEEDBACK -->

<div class="form-group">

<label>💬 Your Feedback</label>

<textarea
    name="feedback"
    placeholder="Tell us what you think..."
    required
></textarea>

</div>


<!-- SUBMIT -->

<button type="submit">

🚀 Submit Feedback

</button>

</form>


<!-- ================= DISPLAY SUBMITTED DATA ================= -->

<?php if ($submitted): ?>

<div class="success">

<h2>🎉 Feedback Submitted Successfully!</h2>

<p>

<strong>👤 Customer:</strong>

<?php echo $name; ?>

</p>


<p>

<strong>📧 Email:</strong>

<?php echo $email; ?>

</p>


<p>

<strong>📦 Product:</strong>

<?php echo $product; ?>

</p>


<p>

<strong>⭐ Rating:</strong>

<span class="stars">

<?php

for ($i = 1; $i <= $rating; $i++) {

    echo "★";

}

?>

</span>

</p>


<p>

<strong>💡 Recommendation:</strong>

<?php echo $recommendation; ?>

</p>


<p>

<strong>💬 Feedback:</strong>

<?php echo $feedback; ?>

</p>

</div>

<?php endif; ?>


</div>

</div>

</body>

</html>