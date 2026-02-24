 <style>
     .custom-verify-btn {
         background-color: #4b65fb;
         color: #ffffff;
     }

     .custom-verify-btn:hover {
         background-color: #9ea3ea !important;
         color: #ffffff;
     }
 </style>
 <div id="{{ $id }}" class="verify-component" style="{{ $style }}">
     <button type="button" class="btn custom-verify-btn mt-1">{{ __('common.verify_otp') }}</button>
 </div>
