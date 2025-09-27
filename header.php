<!DOCTYPE html>
<html>
<head>
    <title>Mr Willie Proxy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1 class='title'>Mr Willie Proxy</h1>
    <nav >
        <a href="user.php?page=home">Home</a> 
        <a href="user.php?page=memes">Memes</a> 
        <a href="user.php?page=premium">Premium</a>
    </nav>
    
</header>
<br> <br> 
<br> 
<br>
<main>
    <script>
        let a = document.querySelectorAll("a");
     a.onClick = function(e){
        e.preventDefault();
    
     }
    </script>

    <style scoped>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;

        }
        header{
            background-color: sienna;
            height: 100px;
            position: fixed;
            width: 100%;
        }
        header h1{
            font-size: 30px;
            align-self: center;
            display: flex;
            justify-self: center;
            margin-bottom: 16px;
        }
        nav{
            display: flex;
            justify-content: space-around;
            cursor: pointer;
            font-size: 23px;
            font-style: italic;
            font-weight: bold;
        }
        a{
            text-decoration: none;
            color: green;

            
        }
        a:hover{
            background-color: rebeccapurple;
        }
    </style>
