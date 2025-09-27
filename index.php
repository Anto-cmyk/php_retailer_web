<!DOCTYPE html>
<html>
 <head>
    <title >Mr Willie Proxy</title>
    <link rel="stylesheet" href="style.css">
</head>

<style>
  *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
    background-color: lightgrey;
  }
  body{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  button{
    padding: 10px 20px;
    margin: 10px;
    font-size: 16px;
    cursor: pointer;
    background-color: purple;
    color: white;
    border: none;
    border-radius: 5px;
  }
  button:hover{
    background-color: darkmagenta;
  }
  h1{
    font-size: 36px;
    margin-bottom: 30px;
    color: yellow;
    margin-top: 6px;
  }

</style>
<body>
    <h1   >Welcome to Mr Willie Proxy</h1>
    <img src="files/AdobeStock_499479836_Preview.jpeg" alt="Mr Willie Proxy" width="500" height="300">
    <p  >Please choose how you want to continue:</p>
    
    <a href="user.php"><button>Continue as User</button></a>
    <a href="admin/login.php"><button>Continue as Admin</button></a>
</body>
</html>
