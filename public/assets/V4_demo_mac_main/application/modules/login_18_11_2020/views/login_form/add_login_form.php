 <style>
            body,
            html {
                margin: 0;
                padding: 0;
                height: 100%;

            }
            .user_card {
                height: 320px;
                width: 350px;
                margin-top: auto;
                margin-bottom: auto;
                background: #231c1c85;
                position: relative;
                display: flex;
                justify-content: center;
                flex-direction: column;
                padding: 10px;
                box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
                -webkit-box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
                -moz-box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);


            }
            .brand_logo_container {
                position: absolute;
                height: 170px;
                width: 170px;
                top: -75px;
                border-radius: 50%;
                background: #888b92;
                padding: 10px;
                text-align: center;
            }
            .brand_logo {
                height: 150px;
                width: 150px;
                border-radius: 50%;
                border: 2px solid white;
            }
            .form_container {
                margin-top: 100px;
            }
            .login_btn {
                width: 100%;
                background: #fdfe00 !important;
                color: black !important;
                border-radius:  5px;
                    text-align: center;
            }
            .login_btn:focus {
                box-shadow: none !important;
                outline: 0px !important;
            }
            .login_container {
                padding: 0 2rem;
            }
            .input-group-text {
                background: #000000 !important;
                color: white !important;
                border: 0 !important;
                border-radius: 0.25rem 0 0 0.25rem !important;
            }
            .input_user,
            .input_pass:focus {
                box-shadow: none !important;
                outline: 0px !important;
            }
            .custom-checkbox .custom-control-input:checked~.custom-control-label::before {
                background-color: #000000 !important;
            }
            .login_mid{
                margin-top: calc(100% - 80%);
            }
            .carousel-caption {
                position: relative;
                right: 11%;
                top: 134px;
                left: 63%;
                z-index: 10;
                padding-top: 20px;
                padding-bottom: 20px;
                color: #fff;
                text-align: center;
            }
            .sldimg{
                height: -webkit-fill-available;
            }
            .lumut {
                font-size: 42px;
                font-weight: bolder;
            }
            .port {
                font-size: 42px;
                color: #fdfe00;
            }
            .link {
                color : #ffffff !important;
            }
        </style>
    
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="4"></li> 

            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="d-block w-100 sldimg" src="<?php echo BASE_URL . 'assets/images/slider/TSS.jpg'; ?>" alt="firstt slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100 sldimg" src="<?php echo BASE_URL . 'assets/images/slider/features1.jpg'; ?>" alt="second slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100 sldimg" src="<?php echo BASE_URL . 'assets/images/slider/features2.jpg'; ?>" alt="Third slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100 sldimg" src="<?php echo BASE_URL . 'assets/images/slider/features3.jpg'; ?>" alt="fourth slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100 sldimg" src="<?php echo BASE_URL . 'assets/images/slider/benefits.jpg'; ?>" alt="fifth slide">
                </div>
                <div class="form-group row mb-4">
                    <div class="col-sm-12"></div>
                </div>
                <div class="form-group row mb-5">

                    <div class="col-sm-4" style="margin-left: 35px;">
                        <img class="" src="<?php echo BASE_URL . 'assets/images/slider/TSS1.png'; ?>" width="300px" alt="main">
                    </div>
                    <div class="col-sm-5" ></div>
                    <div class="col-sm-2" >
                        <img class="" src="<?php echo BASE_URL . 'assets/images/slider/LOGO-LUMUT-PORTju.png'; ?>" width="250px" alt="submain">
                    </div>
                </div>
                <div class="form-group row ">
                    <div class="col-sm-12"></div>
                </div>
                <div class="form-group row mb-5">
                    <div class="col-sm-8"></div>
                    <div class="col-sm-4">
                        
                        <div class="user_card" >

                            <!--  <div class="d-flex justify-content-center">
                                  <div class="brand_logo_container">
                                      <img src="<?php echo IMG_PATH; ?>/login/logo.png" class="brand_logo" alt="Logo">
                                  </div>
                              </div> -->
                            <div class="Col-md-12 " style="text-align: center;color: white;">
                                <span class='lumut'>LUMUT</span><span class='port'>PORT</span>
                            </div>
                            <?php
                                $message = $this->session->flashdata('Messges');
                                if (!empty($message)) {
                                    ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 0px;">
                                      <center><b> <?php echo $message; ?></b></center>
                                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                      </button>
                                  </div>
                            <?php } ?>

                            <div class="d-flex justify-content-center" style="margin-top:30px;color: white;">


                                <?php echo form_open('loginSubmit'); ?>   
                                <!--                        <form name='login_form' id='login_form' action="loginSubmit" method="post" novalidate="">-->

                                <div class="form-group row mb-4">
                                    <label class="col-sm-4 col-form-label" for="username">Username</label>
                                    <div class="col-sm-8">
                                        <input type="text" name="username" id="username" class="form-control input_user" value="" placeholder="username" maxlength="40">
                                    </div>
                                </div>
                                <div class="form-group row mb-4">
                                    <label class="col-sm-4 col-form-label" for="password">Password </label>
                                    <div class="col-sm-8">
                                        <input type="password" name="password" id="password" class="form-control input_pass" value="" placeholder="password" maxlength="40">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <div class="" style="margin-top: 6px">
                                            <a href="#"  class="link">Forgot password?</a>
                                        </div>
                                    </div>
                                    <div class="col-sm-1"> </div>
                                    <div class="col-sm-4 login_btn"> 
                                        <button type="submit"  class="btn"><b>Login</b></button>
                                    </div>
                                    <div class="col-sm-1"> </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="form-group row mb-2">
                    <div class="col-sm-9"></div>
                    <div class="col-sm-2" style="color: #000000;margin-top: auto;font-size: 26px;font-weight:400;margin-right: -15px;">
                        <span class='' style="margin-left: 75px;">Powered by</span>
                    </div>
                    <div class="col-sm-1" >
                        <img class="" src="<?php echo BASE_URL . 'assets/images/slider/neo-ehs-tie-logo.png'; ?>" width="90px" alt="mylogo">
                    </div>
                    
                </div>
        </div>
    </div>

