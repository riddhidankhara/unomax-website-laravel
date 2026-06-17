@extends('layouts.app')
@section('content')

<!-- <div class="global-section">
    <h1>Contact</h1>
    <div class="breadcrumb-section">
        <span class="fa fa-home"></span>
        <span><a href="/">Home</a></span>
        <span><i class="fa fa-angle-right"></i></span>
        <span><a href="#">Contact</a></span>
    </div>
</div> -->

<!-- ContactBoxWrapper -->
<div class="contactBlocksWrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <div class="contactBlocksOuter">
                    <div class="contactBlocks">
                        <img src="{{asset('img/contact/adderess.png')}}" class="img-responsive" alt="">
                        <h4>Address</h4>
                        <!-- <p>Unomax Pens & Stationery Pvt Ltd, Cello House, Corporate Avenue, B Wing, Sonawala Road, Goregaon East, Mumbai - 400 063.</p> -->
                        <p>Unomax Sales and Marketing Pvt Ltd Cello House, Corporate Avenue, B Wing, Sonawala Road, Goregaon East, Mumbai - 400063.</p>
                    </div>

                    <div class="contactBlocks">
                        <img src="{{asset('img/contact/call.png')}}" class="img-responsive" alt="">
                        <h4>Phone</h4>
                        <p><a href="tel:+912240859130">+91 - 22 - 4085 9130</a></p>
                    </div>
                    <div class="contactBlocks">
                        <img src="{{asset('img/contact/mail.png')}}" class="img-responsive" alt="">
                        <h4>Email</h4>
                        <p><a href="mailto:customer@unomaxpens.com">customer@unomaxpens.com</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="secondSectionContact">
    <div class="container">
        <div class="row secondSection">
            <div class="col-md-6 col-md-offset-3">
                <div class="contact-block">
                    <h1>Enquire Here</h1>
                    <form class="enquiry" id="enquiry" method="POST">
                        @csrf
                        <div class="form-group">
                            <select class="selectpicker form-control" id="enquiry_type" title="Enquiry type*" name="enquiry_type" required>
                                <option>Sales India</option>
                                <option>Sales Exports</option>
                                <option>Modern Trade Sales</option>
                                <option>Institutional Sales</option>
                                <option>Product Feedback</option>
                                <option>Distributor / Retail Enquiry</option>
                                <option>Others</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <input type="text" class="form-control" id="inputName" placeholder="Name*" name="name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" name="email" id="inputEmail" placeholder="Email Address*" required>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="address" id="inputAdress" placeholder="Address*" required>
                        </div>
                        <div class="form-group">
                            <input class="form-control" name="mobile" id="inputMobile" placeholder="Contact Number*" required type="text" pattern="[1-9]{1}[0-9]{9}" onkeypress="javascript:return isNumber(event)" minlength="10" maxlength="10">
                        </div>
                        <div class="form-group">
                            <textarea id="textareaOne" name="message" rows="6" class="form-control" placeholder="Message*" required></textarea>
                        </div>

                        <div class="submitBtn text-center">
                            <button id="enquiry_button" onclick="submitEnquiry();">Submit</button>
                            <span id="success"></span>
                            <span id="danger"></span>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-6 distributerBlock" style="display:none;">
                <div class="contact-block" data-aos="fade-left" data-aos-easing="linear">
                    <h1>Our Distributor Partners</h1>
                    <form class="second-form">
                        <div class="form-group">
                            <input type="text" class="form-control" id="inputPincode" placeholder="Enter your pin code">
                        </div>
                        <div class="submitBtn text-center">
                            <button type="submit">Submit</button>
                        </div>
                    </form>

                    <div class="allDistributors">
                        <div class="distrubutorsDataWrapper" data-mcs-theme="dark">
                            <div class="distrubutorsData">
                                <div class="media">
                                    <div class="media-left">
                                        <a href="#">
                                            <img src="{{asset('img/contact/distibutor/door-company-logo.png')}}" class="media-object" alt="Sample Image">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <h4 class="media-heading">Jhon Carter</h4>
                                        <p>Lorem Ipsum is simply dummy text of simply dummy text the printing</p>
                                    </div>
                                </div>
                            </div>

                            <div class="distrubutorsData">
                                <div class="media">
                                    <div class="media-left">
                                        <a href="#">
                                            <img src="{{asset('img/contact/distibutor/door-company-logo.png')}}" class="media-object" alt="Sample Image">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <h4 class="media-heading">Jhon Carter</h4>
                                        <p>Lorem Ipsum is simply dummy text of simply dummy text the printing</p>
                                    </div>
                                </div>
                            </div>

                            <div class="distrubutorsData">
                                <div class="media">
                                    <div class="media-left">
                                        <a href="#">
                                            <img src="{{asset('img/contact/distibutor/door-company-logo.png')}}" class="media-object" alt="Sample Image">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <h4 class="media-heading">Jhon Carter</h4>
                                        <p>Lorem Ipsum is simply dummy text of simply dummy text the printing</p>
                                    </div>
                                </div>
                            </div>

                            <div class="distrubutorsData">
                                <div class="media">
                                    <div class="media-left">
                                        <a href="#">
                                            <img src="{{asset('img/contact/distibutor/door-company-logo.png')}}" class="media-object" alt="Sample Image">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <h4 class="media-heading">Jhon Carter</h4>
                                        <p>Lorem Ipsum is simply dummy text of simply dummy text the printing</p>
                                    </div>
                                </div>
                            </div>

                            <div class="distrubutorsData">
                                <div class="media">
                                    <div class="media-left">
                                        <a href="#">
                                            <img src="{{asset('img/contact/distibutor/door-company-logo.png')}}" class="media-object" alt="Sample Image">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <h4 class="media-heading">Jhon Carter</h4>
                                        <p>Lorem Ipsum is simply dummy text of simply dummy text the printing</p>
                                    </div>
                                </div>
                            </div>

                            <div class="distrubutorsData">
                                <div class="media">
                                    <div class="media-left">
                                        <a href="#">
                                            <img src="{{asset('img/contact/distibutor/door-company-logo.png')}}" class="media-object" alt="Sample Image">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <h4 class="media-heading">Jhon Carter</h4>
                                        <p>Lorem Ipsum is simply dummy text of simply dummy text the printing</p>
                                    </div>
                                </div>
                            </div>

                            <div class="distrubutorsData">
                                <div class="media">
                                    <div class="media-left">
                                        <a href="#">
                                            <img src="{{asset('img/contact/distibutor/door-company-logo.png')}}" class="media-object" alt="Sample Image">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <h4 class="media-heading">Jhon Carter</h4>
                                        <p>Lorem Ipsum is simply dummy text of simply dummy text the printing</p>
                                    </div>
                                </div>
                            </div>

                            <div class="distrubutorsData">
                                <div class="media">
                                    <div class="media-left">
                                        <a href="#">
                                            <img src="{{asset('img/contact/distibutor/door-company-logo.png')}}" class="media-object" alt="Sample Image">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <h4 class="media-heading">Jhon Carter</h4>
                                        <p>Lorem Ipsum is simply dummy text of simply dummy text the printing</p>
                                    </div>
                                </div>
                            </div>

                            <div class="distrubutorsData">
                                <div class="media">
                                    <div class="media-left">
                                        <a href="#">
                                            <img src="{{asset('img/contact/distibutor/door-company-logo.png')}}" class="media-object" alt="Sample Image">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <h4 class="media-heading">Jhon Carter</h4>
                                        <p>Lorem Ipsum is simply dummy text of simply dummy text the printing</p>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ContactBoxWrapper -->
@section('scripts')
<script>
    function isNumber(evt) {
        var iKeyCode = (evt.which) ? evt.which : evt.keyCode
        if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57))
            return false;

        return true;
    }    
    function submitEnquiry() {
        // alert();
        var flag = 0;
        var EmailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/i;
        var phonePattern = /^[0-9]*$/;
        var enquiry_type = $('#enquiry_type').val();
        var name = $('#inputName').val();
        var email = $('#inputEmail').val();
        var address = $('#inputAdress').val();
        var mobile = $('#inputMobile').val();
        var message = $('#textareaOne').val();
        var token = $("input[name='_token']").val();

        if(enquiry_type != '' && enquiry_type!= null)
        {
            $('#enquiry_type').removeClass('error');
        }
        else
        {
            alert("Select Enquiry Type");
            flag=1;
            return false;
        }
        if(name != '' && name!= null)
        {
            $('#inputName').removeClass('error');
        }
        else
        {
            alert("Enter name");
            flag=1;
            return false;
        }        
        if (EmailPattern.test(email) && email != '' && email != null) {
            $('#inputEmail').removeClass('error');
        } else {
            alert("Enter email");
            flag=1;
            return false;
        }
        if(address != '' && address!= null)
        {
            $('#inputAdress').removeClass('error');
        }
        else
        {
            alert("Enter address");
            flag=1;
            return false;
        }
        if(mobile != '' && mobile!= null)
        {
            $('#inputMobile').removeClass('error');
        }
        else
        {
            alert("Enter mobile");
            flag=1;
            return false;
        }
        if(message != '' && message!= null)
        {
            $('#textareaOne').removeClass('error');
        }
        else
        {
            alert("Enter message");
            flag=1;
            return false;
        }

        if (flag == 0) {
            $('#enquiry_button').attr('disabled', true);
            $('#enquiry_button').html('Please wait..');
            var ajax_data = {
                enquiry_type: enquiry_type,
                name: name,
                email: email,
                address: address,
                mobile: mobile,
                message: message,
                _token: token
            }

            $.ajax({
                type: "POST",
                url: '/enquiries',
                data: ajax_data,
                headers: {
                    'X-CSRF-TOKEN': token
                },
                success: function(result) {
                    console.log(result);
                    if (result == 1) {

                        $('#enquiry_button').attr('disabled', false);
                        $("#enquiry").trigger("reset");
                        $('#enquiry_button').html('Submit');
                        $('#success').html('<p class="alert alert-success">Your Enquiry Submitted Successfully !</p>');

                    } else {
                        $('#enquiry_button').attr('disabled', false);
                        $("#enquiry").trigger("reset");
                        $('#enquiry_button').html('Submit');
                        $('#danger').html('<p class="alert alert-error">Something Went Wrong!</p>');
                    }
                    return true;
                },
                error: function() {
                    $('#enquiry_button').attr('disabled', false);
                    $("#enquiry").trigger("reset");
                    $('#enquiry_button').html('Submit');
                    $('#danger').html('<p class="alert alert-error">Something Went Wrong!</p>');
                    return false;
                }
            });
        }
    }

</script>
@endsection
@endsection
