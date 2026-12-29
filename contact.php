  
<!DOCTYPE html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Contact form</title>
</head>

<body>

<link href="contact-form.css" rel="stylesheet">

<div class="fcf-body">

    <div id="fcf-form">
    <h1 class="fcf-h3">Contact us</h1>

	<form id="fcf-form-id" class="fcf-form-class" method="post" action="kirim.php">
        
        <div class="fcf-form-group">
            <label for="Name" class="fcf-label">Your name</label>
            <div class="fcf-input-group">
                <input type="text" id="Name" name="Name" class="fcf-form-control" required>
            </div>
        </div>

        <div class="fcf-form-group">
            <label for="Email" class="fcf-label">Your email address</label>
            <div class="fcf-input-group">
                <input type="email" id="Email" name="Email" class="fcf-form-control" required>
            </div>
        </div>
        
        <div class="fcf-form-group">
            <label for="Subject" class="fcf-label">Subject</label>
            <div class="fcf-input-group">
                <input type="text" id="Subject" name="Subject" class="fcf-form-control" required>
            </div>
        </div>

        <div class="fcf-form-group">
            <label for="Message" class="fcf-label">Your message</label>
            <div class="fcf-input-group">
                <textarea id="Message" name="Message" class="fcf-form-control" rows="6" maxlength="3000" required></textarea>
            </div>
        </div>

        <div class="fcf-form-group">
            <button type="submit" name="kirim" id="fcf-button" class="fcf-btn fcf-btn-primary">Send Message</button>
            <button type="reset" id="fcf-button" class="fcf-btn fcf-btn-primary">Delete Text</button>
        </div>

        <div class="fcf-credit" id="fcf-credit">
        <small>&copy; Established Since 2020 - 2021 ebookinspiringproject.online ™ | All rights reserved.</small>
        </div>

    </form>
    </div>

</div>
 </div>



</body>
</html>