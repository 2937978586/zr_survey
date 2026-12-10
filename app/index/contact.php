<?php
getView('head');
?>
<div class="wrapper">

    <section class="module-cover parallax innerpage" id="home" data-background="<?=IMG?>img_11.png">
        <div class="bg-overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 class="text-center">Contact Us</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="login">
        <div class="d-flex justify-content-center">
            <div class="p-4 bg-info text-danger">
                <h3 class="mt-0 line-bottom">Have any doubts, need more information?</h3>
                <form id="contactForm" action="#" method="post"
                      class="accountAjax" role="form" data-toggle="validator" data-gcaptcha="validate">
                    <div class="form-group">
                        <input id="contactName" name="contactName" type="text" class="form-control"
                               data-error="Enter Your Full Name" placeholder="Your name" required>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input id="contactEmail" name="contactEmail" type="email" class="form-control"
                                       placeholder="Email address" data-error="That email address is invalid" required>
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input id="contactMobile" name="contactMobile" type="text" class="form-control"
                                       placeholder="Mobile number" data-error="Enter Your Mobile No" required>
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" name="contactSubject" id="contactSubject"
                               placeholder="Subject" data-error="Enter Subject here" required>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group">
                    <textarea id="contactMessage" name="contactMessage" class="form-control"
                              placeholder="Write you message here..." style="height:100px;" required></textarea>
                    </div>
                    <div class="form-group">
                        <div class="g-recaptcha" data-sitekey="6LdpSjwUAAAAAM63DunLS18gsksv7joSgtosz6Fr"></div>
                    </div>
                    <div class="form-group">
                        <input type="hidden" name="action" value="send">
                        <button type="submit" class="btn btn-primary">Send Message&nbsp;&nbsp;&nbsp;<i
                                class="fa fa-envelope" aria-hidden="true"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="module no-gutters p-0">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12"><img src="<?=IMG?>jianpan.png" alt=""></div>
            </div>
        </div>
    </section>
<?php
getView('foot');
?>
