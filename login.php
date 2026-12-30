<?php include_once "header.php"; ?>

<main id="main" class="flex-grow-1">
    <section class="hero">
        <div class="container page-container">
            <div class="row align-items-centers g-5">
                <form method="POST" action="loginProcess.php">
                    
            Username: <input type="text" class="form-control" name="username"> <br>
            Password: <input type="password" class="form-control" name="password"> <br> 
            <button type="submit" class="btn btn-primary">login</button>

                </form>
            </div>
        </div>
    </section>
</main>



<?php include_once "footer.php"; ?>