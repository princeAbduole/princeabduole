
<!-- 2. Create account -->
<style type="text/css">
  .create_account{
    background-color: blue;
    color: black;
    padding: 15px;
    margin-bottom: 15px;
    display: grid;
    justify-content: center;

  }
  .create{
      width: 100px;
      border-radius: 10px;
      display: grid;
      justify-content: center;
      margin-top: 15px;
  }
  input{
      width: 290px;
      margin-bottom: 10px;
      margin-top: 10px;
      text-transform: capitalize;
      height: 30px;

      
}
fieldset{
      margin-top: 10px;
      width: 300px;
      display: inline-grid;
      grid-template-rows: right;
      align-items: center;
      margin-right: 50px;
      margin-left: 60px;
      border: 5px solid blue;
      border-radius: 10px;

  }
  button{
      background-color: blue;
      border: none;
      color: black;
      font-family: sans-serif;
      font-weight: bold;
      font-size: 14px;
      text-transform: capitalize;
      display: inline-flex;
      float: right;
      margin-bottom: 35px;
      padding: 15px;
      cursor: pointer;

  }
  button:hover{
      transition: 15s;
      opacity: 0.8;
      border-width: 15px;
      box-shadow: 10px;
      color: gray;
</style>
<fieldset>
  <form action="index.php" method="post">
  <div class="create_account">create account</div>
email: <input type="email" name="email" placeholder="email">
username: <input type="username" name="username" placeholder="username">
password: <input type="password" name="password" placeholder="password">
comfirm password: <input type="password" name="comfirm_password" placeholder="comfirm password">
<button class="create">create</button>
</form>
</fieldset>




