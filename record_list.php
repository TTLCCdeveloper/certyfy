
        <br> 
 <table class="table table-sm table-bordered table-stripped" id="recordsTbl">
        <tr>
            <th> NAME</th>
            <th> COURSE</th>
            <th> DATE</th>
        
        </tr>
   
     </table>


      <?php

require 'db-connect.php';

if (isset($_POST["search"])) {

    $sql = 'SELECT * FROM info';

    $result = mysqli_query($conn,$sql); 
    while ($row = mysqli_fetch_array($result)) {
?>
        <table class="table table-sm table-bordered table-stripped" id="recordsTbl">
            <tr>
            <td> <?php echo $row["fname"] ?> </td>
            <td> <?php echo $row["course"] ?> </td>
            <td> <?php echo $row["dateAttended"] ?> </td>
        
            
        </tr>
    </table>
        
        <?php
    }
}
 
?>
<br>
</center>
</body>
</html>