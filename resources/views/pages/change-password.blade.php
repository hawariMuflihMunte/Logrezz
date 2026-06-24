@extends('layouts.master')

@section('content')

<div class="row">
   <div class="col-12">
      <div id="success-message">
         @if (session('success'))
         @endif
      </div>

      <div class="card shadow-lg">
         <div class="card-header text-white">
            <h4 class="card-title mb-0 flex-grow-1">Ubah Kata Sandi</h4>
         </div>

         <div class="card-body">
            <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

               <div class="mb-3 row">
                  <label for="current_password" class="col-md-3 col-form-label">Kata Sandi Lama</label>
                  <div class="col-md-9">
                     <div class="input-group">
                        <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required minlength="8">
                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="current_password">
                           <i class="ri-eye-off-line"></i>
                        </button>
                     </div>
                     @error('current_password')
                        <span class="text-danger error-message">{{ $message }}</span>
                     @enderror
                  </div>
               </div>

               <div class="mb-3 row">
                  <label for="new_password" class="col-md-3 col-form-label">Kata Sandi Baru</label>
                  <div class="col-md-9">
                     <div class="input-group">
                        <input type="password" id="new_password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" required minlength="8">
                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="new_password">
                           <i class="ri-eye-off-line"></i>
                        </button>
                     </div>
                     @error('new_password')
                        <span class="text-danger error-message">{{ $message }}</span>
                     @enderror
                  </div>
               </div>

               <div class="mb-3 row">
                  <label for="new_password_confirmation" class="col-md-3 col-form-label">Konfirmasi Kata Sandi</label>
                  <div class="col-md-9">
                     <div class="input-group">
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required minlength="8">
                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="new_password_confirmation">
                           <i class="ri-eye-off-line"></i>
                        </button>
                     </div>
                  </div>
               </div>

               <div class="row justify-content-end">
                  <div class="col-md-9">
                     <button type="submit" class="btn btn-primary">Simpan</button>
                  </div>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>

<script>
   document.addEventListener('DOMContentLoaded', function () {
      document.body.addEventListener('click', function (e) {
         if (e.target.closest('.toggle-password')) {
            let button = e.target.closest('.toggle-password');
            let input = document.getElementById(button.dataset.target);
            let icon = button.querySelector('i');
            let isPassword = input.type === "password";

            input.type = isPassword ? "text" : "password";
            icon.classList.toggle('ri-eye-line', isPassword);
            icon.classList.toggle('ri-eye-off-line', !isPassword);
         }
      });

      document.body.addEventListener('input', function (e) {
         if (e.target.matches('input')) {
            let parent = e.target.closest('.col-md-9');
            let errorSpan = parent?.querySelector('.error-message');

            if (errorSpan) {
               errorSpan.remove();
               e.target.classList.remove('is-invalid');
            }
         }
      });
   });
</script>
@endsection
