<x-dashboard>
    <x-slot:title>{{ $title }}</x-slot>
    <h3>Welcome to User</h3>
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <div class="row">
            <!-- User Info Card -->
            <div class="col-lg-6">
                <div class="card shadow mb-4">
                    <!-- Card Header -->
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body text-center">
                        <!-- Display user profile picture -->
                        <!-- Tampilkan gambar profil jika ada -->
                        @if (isset($user['profile_picture_url']) && !empty($user['profile_picture_url']))
                        <img src="{{ $user['profile_picture_url'] }}" class="img-fluid rounded-circle mb-3" alt="User Profile Picture" style="width: 150px; height: 150px;">
                    @else
                        <img src="default-profile.png" class="img-fluid rounded-circle mb-3" alt="Default Profile Picture" style="width: 150px; height: 150px;">
                    @endif
                        <div class="row mb-3">
                            <div class="col-sm-4 font-weight-bold">Username:</div>
                            <div class="col-sm-8">{{ $user['username'] }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 font-weight-bold">Full Name:</div>
                            <div class="col-sm-8">{{ $user['full_name'] }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 font-weight-bold">Email:</div>
                            <div class="col-sm-8">{{ $user['email'] }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="col-lg-6">
                <div class="card shadow mb-4">
                    <!-- Card Header -->
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body text-center">
                        <a href="#" class="btn btn-primary btn-icon-split mb-2" data-toggle="modal" data-target="#editProfileModal">
                            <span class="icon text-white-50">
                                <i class="fas fa-edit"></i>
                            </span>
                            <span class="text">Edit Profile</span> <!-- Tambahkan teks di sebelah ikon -->
                        </a>

                        <!-- Button to Open Logout Confirmation Modal -->
                        <button type="button" class="btn btn-danger btn-icon-split mb-2" data-toggle="modal" data-target="#logoutModal">
                            <span class="icon text-white-50">
                                <i class="fas fa-sign-out-alt"></i>
                            </span>
                            <span class="text">Logout</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
        <!-- Modal -->
        <div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('updateProfile') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <!-- Full Name -->
                            <div class="form-group">
                                <label for="full_name">Full Name</label>
                                <input type="text" name="full_name" class="form-control" id="full_name" value="{{ old('full_name') }}" required>
                            </div>
        
                            <!-- Profile Picture -->
                            <div class="form-group">
                                <label for="profile_picture">Profile Picture</label>
                                <input type="file" name="profile_picture" class="form-control-file" id="profile_picture" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Logout Confirmation Modal -->
        <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to logout?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <!-- Form to Handle Logout -->
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Success Notification Modal -->
        <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-success">
                        <h5 class="modal-title text-white" id="successModalLabel">Success</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        {{ session('success') }}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" data-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Error Notification Modal -->
        <div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="errorModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-danger">
                        <h5 class="modal-title text-white" id="errorModalLabel">Error</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <!-- /.container-fluid -->
    <script>
        $(document).ready(function() {
            // Cegah submit default pada form dan lanjutkan dengan submit form setelah interaksi custom
            $('form').on('submit', function(e) {
                e.preventDefault(); // Mencegah submit form default
                alert('Form Submitted!'); // Notifikasi submit
                this.submit(); // Melanjutkan submit form setelah pencegahan
            });
    
            // Jika ada session success, tampilkan modal success
            @if(session('success'))
                $('#successModal').modal('show'); // Tampilkan modal sukses
            @endif
    
            // Jika ada errors, tampilkan modal error
            @if($errors->any())
                $('#errorModal').modal('show'); // Tampilkan modal error
            @endif
        });
    
        // Jika update sukses, tutup modal edit profile dan tampilkan pesan sukses
        @if(session('success'))
            $(document).ready(function(){
                $('#editProfileModal').modal('hide'); // Tutup modal edit
                $('#successModal').modal('show'); // Tampilkan modal sukses
            });
        @endif
    
        // Jika ada error, modal edit profile akan tetap terbuka dan tampilkan pesan error
        @if($errors->any())
            $(document).ready(function(){
                $('#editProfileModal').modal('show'); // Tetap buka modal edit jika error
                $('#errorModal').modal('show'); // Tampilkan modal error
            });
        @endif
    </script>    
</x-dashboard>