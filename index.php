<!DOCTYPE html>
<html>
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Car Selection</title>
        <link rel ="stylesheet" href="assets/css/style.css">
    </head>

    <body>
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-6">
                    <img src="assets/images/car1.avif" alt="car image" style="width:100vh", height="700px">
                </div>
                
            
                <div class="col-md-6">
                    <h2>Choose your car</h2>
                    <form method="POST" action="store.php">
                        <label>Name</label>
                        <input type="text" name="name" required>
                        <label>Phone number</label>
                        <input type="text" name="phone" required>
                        <label>Email</label>
                        <input type="email" name="email" required>
                        <label>Address</label>
                        <textarea type="address" name="address" required></textarea>
                        <label>Select Car type</label>
                        <div class="checkbox-group">
                            <label>
                                <input type ="checkbox" name="car_types[]" value="Hatchback">Hatchback
                            </label>
                            <label>
                                <input type="checkbox" name="car_types[]" value="sedan">Sedan
                            </label>
                            <label>
                                <input type="checkbox" name="car_types[]" value="SUV">SUV
                            </label>
                        </div>
                        <button type="submit" name="submit">Submit</button>
                    </form>
                </div>
            </div>    
        </div>
    </body>
</html>