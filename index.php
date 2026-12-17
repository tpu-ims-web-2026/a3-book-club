<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BookNest | Book Review Club</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar">

            <a href="index.html" class="logo">
                BookNest
            </a>

            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#books">Books</a></li>
                <li><a href="#reviews">Reviews</a></li>
                <li><a href="#join">Community</a></li>
            </ul>

           <div class="nav-actions">

    <?php if (isset($_SESSION['user_id'])): ?>

       <span>
    Welcome, <?= htmlspecialchars($_SESSION['name'] ?? 'Member') ?>
    (<?= htmlspecialchars(ucfirst($_SESSION['role'] ?? 'member')) ?>)
</span>

        <a href="includes/auth.php?logout=1" class="login-button">
            Log Out
        </a>

    <?php else: ?>

        <a href="login.html" class="login-button">Log In</a>
        <a href="register.html" class="nav-button">Sign Up</a>

    <?php endif; ?>

</div>

        </nav>
    </header>


    <!-- HERO SECTION -->
    <section class="hero" id="home">

        <div class="hero-content">

            <p class="hero-label">WELCOME TO BOOKNEST</p>

            <h1>
                Every Book Has
                <span>A Story to Share.</span>
            </h1>

            <p class="hero-description">
                Discover amazing books, share your reviews,
                rate your favorite stories, and connect with
                a community of passionate readers.
            </p>

            <div class="hero-buttons">
                <a href="#books" class="primary-button">
                    Explore Books
                </a>

                <a href="register.html" class="secondary-button">
                    Join Our Community
                </a>
            </div>

        </div>

        <div class="hero-image">
            <img src="images/logo/main_page.jpeg"
                 alt="A cozy reading space">
        </div>

    </section>


    <!-- ABOUT SECTION -->
    <section class="about" id="about">

        <div class="section-heading">

            <p class="section-label">WHO WE ARE</p>

            <h2>A Community Built Around Books</h2>

            <p>
                BookNest is a book review community where readers
                discover books, share their opinions, and rate
                their reading experiences. Every review matters
                and every reader has a voice.
            </p>

        </div>

        <div class="about-cards">

            <div class="about-card">

                <div class="about-icon">📚</div>

                <h3>Discover Books</h3>

                <p>
                    Explore books added by community members
                    and find your next favorite story.
                </p>

            </div>

            <div class="about-card">

                <div class="about-icon">⭐</div>

                <h3>Rate and Review</h3>

                <p>
                    Give books a rating from 1 to 5 stars
                    and share your personal opinions.
                </p>

            </div>

            <div class="about-card">

                <div class="about-icon">🤝</div>

                <h3>Connect with Readers</h3>

                <p>
                    Discover different perspectives and
                    connect with people who love reading.
                </p>

            </div>

        </div>

    </section>


    <!-- FEATURED BOOKS -->
    <section class="featured-books" id="books">

        <div class="section-title">

            <div>
                <p class="section-label">EXPLORE OUR COLLECTION</p>
                <h2>Featured Books</h2>
            </div>

            <a href="books.html" class="view-all">
                View All Books →
            </a>

        </div>


        <div class="book-grid">

            <!-- BOOK 1 -->
            <div class="book-card">

                <div class="book-cover">
                    <img src="https://covers.openlibrary.org/b/isbn/9780241293850-L.jpg"
                         alt="Madonna in a Fur Coat">
                </div>

                <div class="book-info">

                    <h3>Madonna in a Fur Coat</h3>

                    <p class="book-author">
                        Sabahattin Ali
                    </p>

                    <div class="book-rating">
    <span class="rating-value">Not rated yet</span>
</div>

                    <span class="book-category">Novel</span>

                    <a href="books-detail.html?id=7" class="book-link">
    View Details →
</a>
                </div>

            </div>


            <!-- BOOK 2 -->
            <div class="book-card">

                <div class="book-cover">
                    <img src="https://covers.openlibrary.org/b/isbn/9780451524935-L.jpg"
                         alt="1984">
                </div>

                <div class="book-info">

                    <h3>1984</h3>

                    <p class="book-author">
                        George Orwell
                    </p>

                    <div class="book-rating">
    <span class="rating-value">Not rated yet</span>
</div>

                    <span class="book-category">Dystopian Fiction</span>

                    <a href="books-detail.html?id=6" class="book-link">
    View Details →
</a>

                </div>

            </div>


            <!-- BOOK 3 -->
            <div class="book-card">

                <div class="book-cover">
                    <img src="https://covers.openlibrary.org/b/isbn/9780156012195-L.jpg"
                         alt="The Little Prince">
                </div>

                <div class="book-info">

                    <h3>The Little Prince</h3>

                    <p class="book-author">
                        Antoine de Saint-Exupéry
                    </p>

                    <div class="book-rating">
    <span class="rating-value">Not rated yet</span>
</div>

                    <span class="book-category">Fiction</span>

                    <a href="books-detail.html?id=8" class="book-link">
    View Details →
</a>

                </div>

            </div>


            <!-- BOOK 4 -->
            <div class="book-card">

                <div class="book-cover">
                    <img src="https://covers.openlibrary.org/b/isbn/9780140449136-L.jpg"
                         alt="Crime and Punishment">
                </div>

                <div class="book-info">

                    <h3>Crime and Punishment</h3>

                    <p class="book-author">
                        Fyodor Dostoevsky
                    </p>

                    <div class="book-rating">
    <span class="rating-value">Not rated yet</span>
</div>

                    <span class="book-category">Classic</span>

                    <a href="books-detail.html?id=9" class="book-link">
    View Details →
</a>

                </div>

            </div>

        </div>


        <!-- ADD BOOK BUTTON -->
        <div class="add-book-area">

            <h3>Have a Book to Share?</h3>

            <p>
                Add your favorite book to our community collection.
            </p>

            <a href="add-book.html" class="primary-button">
                + Add a Book
            </a>

        </div>

    </section>


    <!-- RECENT REVIEWS -->
    <section class="recent-reviews" id="reviews">

        <div class="section-title">

            <div>
                <p class="section-label">COMMUNITY VOICES</p>
                <h2>Recent Reviews</h2>
            </div>

            <a href="reviews.html" class="view-all">
                View All Reviews →
            </a>

        </div>


        <div class="review-grid">

            <!-- REVIEW 1 -->
            <div class="review-card">

                <div class="review-header">

                    <div class="review-user">
                        <div class="user-avatar">A</div>

                        <div>
                            <h3>Alex Morgan</h3>
                            <p>BookNest Member</p>
                        </div>
                    </div>

                    <span class="stars">★★★★★</span>

                </div>

                <h4>The Little Prince</h4>

                <p>
                    A beautiful story that reminds us to look
                    beyond appearances. One of my favorite books!
                </p>

            </div>


            <!-- REVIEW 2 -->
            <div class="review-card">

                <div class="review-header">

                    <div class="review-user">
                        <div class="user-avatar">S</div>

                        <div>
                            <h3>Sarah Wilson</h3>
                            <p>BookNest Member</p>
                        </div>
                    </div>

                    <span class="stars">★★★★☆</span>

                </div>

                <h4>1984</h4>

                <p>
                    A thought-provoking novel that makes you
                    question society, freedom, and control.
                </p>

            </div>


            <!-- REVIEW 3 -->
            <div class="review-card">

                <div class="review-header">

                    <div class="review-user">
                        <div class="user-avatar">J</div>

                        <div>
                            <h3>James Taylor</h3>
                            <p>BookNest Member</p>
                        </div>
                    </div>

                    <span class="stars">★★★★★</span>

                </div>

                <h4>Crime and Punishment</h4>

                <p>
                    A powerful psychological novel with
                    unforgettable characters and deep ideas.
                </p>

            </div>

        </div>

    </section>


    <!-- JOIN SECTION -->
    <section class="join-section" id="join">

        <div class="join-content">

            <p class="section-label">BECOME A BOOKNEST MEMBER</p>

            <h2>Your Next Favorite Book<br>Is Waiting for You.</h2>

            <p>
                Join our reading community, add books,
                write reviews, and discover stories
                through the eyes of other readers.
            </p>

            <a href="register.html" class="join-button">
                Join BookNest →
            </a>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-content">

            <div class="footer-brand">

                <a href="index.html" class="logo">
                    BookNest
                </a>

                <p>
                    A community brought together by books.
                </p>

            </div>


            <div class="footer-links">

                <h3>Explore</h3>

                <a href="#home">Home</a>
                <a href="#about">About Us</a>
                <a href="#books">Books</a>
                <a href="#reviews">Reviews</a>

            </div>


            <div class="footer-links">

                <h3>Account</h3>

                <a href="login.html">Log In</a>
                <a href="register.html">Sign Up</a>
                <a href="add-book.html">Add a Book</a>

            </div>


            <div class="footer-links">

                <h3>Community</h3>

                <a href="#join">Join Us</a>
                <a href="reviews.html">Member Reviews</a>

            </div>

        </div>


        <div class="footer-bottom">

            <p>© 2026 BookNest. All rights reserved.</p>

            <p>Every book has a story to share.</p>

        </div>

    </footer>

</body>
</html>
