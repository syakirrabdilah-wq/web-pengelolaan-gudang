<div class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h1 class="h4 mb-0"><b>G-Zora</b> Gudang</h1>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Masuk untuk memulai sesi</p>

            <form wire:submit="login">
                <div class="input-group mb-3">
                    <input type="email" class="form-control" placeholder="Email" wire:model="email" autocomplete="username" autofocus>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
                    @error('email') <span class="text-danger small w-100">{{ $message }}</span> @enderror
                </div>
                <div class="input-group mb-3">
                    <input type="password" class="form-control" placeholder="Password" wire:model="password" autocomplete="current-password">
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
                    @error('password') <span class="text-danger small w-100">{{ $message }}</span> @enderror
                </div>
                <div class="row">
                    <div class="col-7">
                        <div class="icheck-primary">
                            <input type="checkbox" id="remember" wire:model="remember">
                            <label for="remember">Ingat saya</label>
                        </div>
                    </div>
                    <div class="col-5">
                        <button type="submit" class="btn btn-primary btn-block" wire:loading.attr="disabled">Masuk</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
