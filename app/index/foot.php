
<footer class="footer">
    <div class="footer-widgets bg-dark">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 text-center">
                    <h2>Connect <span>With Us</span></h2>
                    <br><br>
                    <ul class="social-icons">
                        <li>
                            <a href="#" class="icon-insta" target="_blank"><i class="fa fa-instagram fa-2x"></i></a>
                        </li>
                        <li>
                            <a href="#" class="icon-facebook" target="_blank"><i class="fa fa-facebook-f fa-2x"></i></a>
                        </li>
                        <li>
                            <a href="#" class="icon-twitter" target="_blank"><i class="fa fa-twitter fa-2x"></i></a>
                        </li>
                        <li>
                            <a href="#" class="icon-google" target="_blank"><i class="fa fa-youtube fa-2x"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>
                        <a href="#">Privacy Policy</a>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <a href="#">Terms Of User</a>
                    </p>
                    <div class="copyright">
                        <p>
                            © 2023-<?=date("Y")?> <?=conf('name')?> · 孜然 (Cumin) · MIT License<br>
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="float-right align-middle">
                        <div id="ytWidget"></div>
                        <img src="<?=conf('img_logo')?>" class="align-middle">
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="<?=JS?>widget.js" type="text/javascript"></script>
</div>
<a class="scroll-top" href="#top"><i class="fa fa-angle-up"></i></a>
<div id="infoModal" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cookie Usage</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p>
                    A cookie is a small amount of data that is sent to your browser
                    from a web server and stored on your computer’s hard drive. We use
                    cookies to personalise content and ads, to provide social media
                    features and to analyse our traffic. We also share information
                    about your use of our site with our social media, advertising and
                    analytics partners who may combine it with other information that
                    you’ve provided to them or that they’ve collected from your use of
                    their services. Currently, cookies are utilized by ZrSurvey                        within the following four primary categories or uses:<br>(1)
                    Necessary cookies help make a website usable by enabling basic
                    functions like page navigation and access to secure areas of the
                    website. The website cannot function properly without these
                    cookies. Name: PHPSESSID<br>(2) Statistic cookies help website
                    owners to understand how visitors interact with websites by
                    collecting and reporting information anonymously. e.g. _ga, _gid
                    and _gat which are Google Analytics Cookies<br>(3) targeting
                    cookies which are utilized to measure webviewing for market
                    research purposes.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-primary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<script src="<?=JS?>jquery-3.2.1.min.js"></script>
<script src="<?=JS?>bootstrap.bundle.min.js"></script><!--!‭‪‏‫‬‎‫‬‏‭‫‫‭‬‪‭‫‎‭‪‬‭‫‫-->
<script src="<?=JS?>plugins.min.js"></script><!--!‭‪‏‫‬‎‫‬‏‭‫‫‭‬‪‭‫‎‭‪‬‭‫‫-->
<script src="<?=JS?>jquery.fancybox.min.js"></script>
<script src="<?=JS?>owl.carousel.min.js"></script>
<script src="<?=JS?>custom.min.js"></script>
<script src="<?=JS?>validator.js" type="text/javascript"></script>
<script>
    $(document).ready(function () {
        $.cookieBar({
            style: "bottom-right",
            infoLink: "/admin/login/rule?key=user_privacy_rule",
            infoTarget: "_blank",
            privacy: "bs_modal",
            privacyContent: "#infoModal",
        });
    });
</script>

<script>
    $("[data-fancybox]").fancybox({
        toolbar: false,
        smallBtn: false,
        iframe: {
            css: {
                height: "400px",
            },
            preload: true,
        },
    });
    $(document).ready(function () {
        $(".touch-slider").owlCarousel({
            items: 3,
            loop: true,
            autoplay: true,
            autoplayTimeout: 1000,
            autoplayHoverPause: true,
        });
    });
</script>
</body>
</html>