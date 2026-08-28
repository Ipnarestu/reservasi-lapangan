<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti - Sport Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: url('{{ asset("storage/backgrounds/background1.jpeg") }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .upload-wrapper {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 40px;
            margin: 30px auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            max-width: 600px;
            border-top: 5px solid #2e7d32;
        }

        .qr-preview {
            max-width: 150px;
            height: auto;
            border-radius: 10px;
            border: 2px solid #e9ecef;
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            border: 3px solid #2e7d32;
            object-fit: cover;
        }

        .btn-back {
            border-radius: 50px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            transform: translateX(-5px);
        }

        .btn-upload {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #2e7d32, #388e3c);
            border: none;
            color: white;
        }

        .btn-upload:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(46, 125, 50, 0.35);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="upload-wrapper">
            <a href="{{ route('customer.transactions') }}" class="btn btn-outline-secondary btn-back mb-3">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Booking Saya
            </a>

            <h4 class="mb-3 text-center">
                <i class="fas fa-upload text-success me-2"></i>Upload Bukti Pembayaran
            </h4>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="text-center mb-4">
                <div class="bg-light p-3 rounded-3 d-inline-block">
                    <img src="{{ asset('storage/qris/qrcode.jpeg') }}" 
                         alt="QRIS" 
                         class="qr-preview"
                         onerror="this.src='https://via.placeholder.com/150x150/2e7d32/ffffff?text=QRIS'">
                </div>
                <h6 class="mt-3">
                    <i class="fas fa-qrcode text-success me-2"></i>Scan QRIS untuk Pembayaran
                </h6>
                <p class="text-muted small">Gunakan aplikasi e-wallet atau mobile banking</p>
                <div class="alert alert-warning small d-inline-block">
                    <strong>Total:</strong> Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                </div>
                <div class="mt-2">
                    <p class="small mb-0">Transfer ke:</p>
                    <strong>Sport Center</strong>
                    <br>
                    <span class="text-muted small">No. Rekening: 1234-5678-9012 (BCA)</span>
                </div>
            </div>

            <hr>

            <form action="{{ route('customer.pay.transaction', $transaction->id) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="bukti" class="form-label fw-bold">
                        <i class="fas fa-file-image me-1"></i>Pilih File Bukti Transfer
                    </label>
                    <input type="file" name="bukti" id="bukti" 
                           class="form-control @error('bukti') is-invalid @enderror" 
                           accept="image/*" 
                           style="padding: 12px; border: 2px dashed #2e7d32; border-radius: 10px; cursor: pointer;"
                           required>
                    <small class="text-muted">Format: JPG, PNG (max 2MB)</small>
                    @error('bukti')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div id="previewContainer" style="display: none;" class="text-center mb-3">
                    <p class="fw-bold small text-success">
                        <i class="fas fa-check-circle me-1"></i>Preview Bukti Transfer:
                    </p>
                    <img id="previewImage" src="#" alt="Preview" class="preview-image">
                </div>

                <div class="alert alert-info small">
                    <i class="fas fa-info-circle me-1"></i>
                    Pastikan bukti transfer Anda jelas dan terlihat nominal pembayaran.
                </div>

                <button type="submit" class="btn btn-upload w-100">
                    <i class="fas fa-upload me-2"></i>Upload Bukti
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('bukti').addEventListener('change', function(e) {
            const file = this.files[0];
            const previewContainer = document.getElementById('previewContainer');
            const previewImage = document.getElementById('previewImage');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImage.src = event.target.result;
                    previewContainer.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                previewContainer.style.display = 'none';
            }
        });

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#2e7d32',
                confirmButtonText: 'OK'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'OK'
            });
        @endif
    </script>
</body>
</html>