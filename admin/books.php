<!--  -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Admin - Books
    </title>
    <?php
        include("partials/header.php");
    ?>

    <link rel="stylesheet" href="resources/styles/books/books.css"/>
    <script src="resources/scripts/books/books.js"></script>

    <link rel="stylesheet" href="resources/styles/books/table.css"/>
    <script src="resources/scripts/books/table.js"></script>

    <link rel="stylesheet" href="resources/styles/books/sales.css"/>
    <script src="resources/scripts/books/sales.js"></script>

    <script src="resources/scripts/books/gj.js"></script>
    
</head>
<body>

    <div class="main-cont">
        <?php
            include("partials/nav.php");
        ?>
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                    Books
                </span>
                <span>
                    
                </span>
            </div>
        </div>

        <div class="content-cont">
            <div class="books-cont">
                <?php
                    if(isset($_POST["addID"])){
                        echo $_SESSION["brCode"] = $_POST["addID"];
                    }

                    if(isset($_GET["branch"])){
                        
                        if($_GET["branch"] == "" || $_GET["branch"] == NULL){

                            include("partials/books/business.php");
                        }else{

                            $busID = $_GET["branch"];
                            $_SESSION["branch"] = $busID;

                            $select = "SELECT * FROM `businessprofile` WHERE `BusinessID` = '$busID'";
                            $result = mysqli_query($conn, $select);

                            if($result){
                                if(mysqli_num_rows($result) > 0){
                                    include("partials/books/book.php");
                                }else{
                                    ?>
                                        <script>
                                            $(function(){
                                                $("div.books-cont").removeClass("open");
                                            });
                                        </script>
                                    
                                    <?php
                                    include("partials/books/business.php");
                                }
                            }
                        }
                    }else{
                        include("partials/books/business.php");
                    }
                ?>
            </div>
        </div>
    </div>

    <?php 
        include("partials/footer.php");
    ?>
</body>
</html>