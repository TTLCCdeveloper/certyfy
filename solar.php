           <?php
// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the submitted name, course, and date attended
    $module1 = $_POST['module1'];
    $module2 = $_POST['module2'];
    $module3 = $_POST['module3'];
    $module4 =  $_POST['module4'];
    $module5 =  $_POST['module5'];
    
    // Validate the inputs (you can add more validation if needed)
    if (!empty( $module1) && !empty( $module2) && !empty( $module3) && !empty( $module4) && !empty( $module5)) {
        // Database credentials
        // Database credentials
        $dbHost = 'localhost';
        $dbName = 'certificates';
        $dbUser = 'root';
        $dbPass = '';

        // Create a new database connection
        $conn = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);

        // Prepare the SQL statement to insert the information into the "info" table
        $stmt = $conn->prepare('INSERT INTO solar (module1,module2,module3,module4,module5) VALUES ( :module1,:module2,:module3,:module4,:module5)');
        // Bind the parameters
        $stmt->bindParam(':module1', $module1);
        $stmt->bindParam(':module2', $module2);
        $stmt->bindParam(':module3', $module3);
        $stmt->bindParam(':module4', $module4);
        $stmt->bindParam(':module5', $module5);
       
        // Execute the query
        if ($stmt->execute()) {
            // Insertion successful
            $success = 'Information added successfully.';
            header('Location:certSolar.php');
        } else {
            // Insertion failed
            $error = 'Failed to add information.';
        }
    } else {
        // Missing input
        $error = 'Please fill in all the fields.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
   
    <link rel="stylesheet" href="login.css">
</head>
<body>
      

    <?php if (isset($error)) { ?>
        <p><?php echo $error; ?></p>
    <?php } ?>

    <?php if (isset($success)) { ?>
        <p><?php echo $success; ?></p>
    <?php } ?>
    <style type="text/css">
        button{
            height: 50px;
            padding: 5px;
            border: 1px solid rosybrown;
           border-radius: 20px;
            color: black;
            text-align: center;
          
        }
        button:hover{
            background: rosybrown;
            color: white;
            transition: 0.5s;

        }
        a{
            color: black;
        }
        a:hover{
color: white;
        }
        input{
            border-top: transparent;
            border-right: transparent;
            border-left: transparent;
            border-bottom: 2px solid rosybrown;
        }
        .form-button{
            border: 2px solid rosybrown;
            background: transparent;
            color: black;
        }
        .form-button:hover{
            color: white;
            background: rosybrown;
            transition: 0.5s;
        }
    </style>
    <center>
<h2> Add Information</h2>
    <form method="POST" action="" >
   
        <label>module1:</label><br>
        <input type="text" name="module1"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;" w-100><br>

        <label>module2:</label><br>
        <input type="text" name="module2"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>

        <label>module3:</label><br>
        <input type="text" name="module3"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>

        <label> module4:</label><br>
        <input type="text" name="module4"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>
        <label> module5:</label><br>
        <input type="text" name="module5"required placeholder="enter name of module" style="border-bottom: 2px solid rosybrown; border-top: transparent; border-right: transparent; border-left: transparent;"><br>
   
        

<style type="text/css">.form-button{background: transparent; color: black;} .form-button:hover{background: rosybrown; transition: 0.5s; color: white;}</style>
        <input type="submit" value="Add Information" class="form-button" style="border: 2px solid rosybrown;">

    </form> </center>
</body>
</html>
                    <div class="row">
                        <div class="col-md-12">
                            <!---<button type="submit" class="btn bg-gradient-dark w-100">Save Record</button>--->
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>
<script>
    $(function(){
        
        $('#record-form').submit(function(e){
            e.preventDefault()
            $('.pop-alert').remove()
            var _this = $(this)
            var el = $('<div>')
            el.addClass("pop-alert alert alert-danger text-light")
            el.hide()
            start_loader()
            $.ajax({
                url:'./action.php?action=save_record',
                method:'POST',
                data:$(this).serialize(),
                dataType:'json',
                error:err=>{
                    console.error(err)
                    el.text("An error occured while saving data")
                    _this.prepend(el)
                    el.show('slow')
                    $('html, body').scrollTop(_this.offset().top - '150')
                    end_loader()
                },
                success:function(resp){
                    if(resp.status == 'success'){
                        if(!!resp.view_path){
                            console.log(resp.view_path)
                            window.open(resp.view_path)
                        }
                        location.href= './?page=record_list';
                        // location.reload()
                    }else if(!!resp.msg){
                        el.text(resp.msg)
                        _this.prepend(el)
                        el.show('slow')
                        $('html, body').scrollTop(_this.offset().top - '150')
                    }else{
                        el.text("An error occured while saving data")
                        _this.prepend(el)
                        el.show('slow')
                        $('html, body').scrollTop(_this.offset().top - '150')
                    }
                    end_loader()
                    console

                }
            })
        })
    })
</script>









<div class="col-lg-4 col-md-6 col-sm-12 col-xs-12 mb-3">
                                <div class="input-group input-group-dynamic  <?= isset($meta['suffix']) ? 'is-filled' : '' ?>">
                                    <label for="suffix" class="form-label">designed by Andile & Blessed</label>
                                    <input type="text" id="suffix" name="suffix" value="<?= isset($meta['suffix']) ? $meta['suffix'] : '' ?>" class="form-control">
                                </div>
                            </div>