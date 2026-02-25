<!-- Book Detail Modal -->
<div class="modal fade" id="bookDetailModal" tabindex="-1" aria-labelledby="bookDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bookDetailModalLabel">Detail Buku</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-4">
            <div class="text-center">
              <img id="modalBookCover" src="" alt="Cover Buku" class="img-fluid rounded shadow" 
                   style="max-height: 400px; cursor: pointer;" onclick="zoomImage(this.src)">
              <div class="mt-2">
                <small class="text-muted">Klik gambar untuk zoom</small>
              </div>
            </div>
          </div>
          <div class="col-md-8">
            <h4 id="modalBookTitle" class="mb-3"></h4>
            
            <div class="row mb-3">
              <div class="col-6">
                <strong>Kode Buku:</strong>
                <p id="modalBookCode" class="text-muted"></p>
              </div>
              <div class="col-6">
                <strong>ISBN:</strong>
                <p id="modalBookIsbn" class="text-muted"></p>
              </div>
            </div>
            
            <div class="row mb-3">
              <div class="col-12">
                <strong>Pengarang:</strong>
                <p id="modalBookAuthor" class="text-muted"></p>
              </div>
            </div>
            
            <div class="row mb-3">
              <div class="col-12">
                <strong>Penerbit:</strong>
                <p id="modalBookPublisher" class="text-muted"></p>
              </div>
            </div>
            
            <div class="row mb-3">
              <div class="col-6">
                <strong>Tahun Terbit:</strong>
                <p id="modalBookYear" class="text-muted"></p>
              </div>
              <div class="col-6">
                <strong>Kategori:</strong>
                <p id="modalBookCategory" class="text-muted"></p>
              </div>
            </div>
            
            <div class="row mb-3">
              <div class="col-12">
                <strong>Lokasi Rak:</strong>
                <p id="modalBookLocation" class="text-muted"></p>
              </div>
            </div>
            
            <div class="row mb-3">
              <div class="col-12">
                <strong>Deskripsi:</strong>
                <p id="modalBookDescription" class="text-muted"></p>
              </div>
            </div>
            
            <div class="row mb-3">
              <div class="col-6">
                <strong>Stok:</strong>
                <p id="modalBookStock" class="text-muted"></p>
              </div>
              <div class="col-6">
                <strong>Status:</strong>
                <p id="modalBookStatus" class="text-muted"></p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="button" id="modalBorrowBtn" class="btn btn-primary" onclick="borrowBookFromModal()">
          <i class="fas fa-hand-holding me-2"></i>Pinjam Buku
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Image Zoom Modal -->
<div class="modal fade" id="imageZoomModal" tabindex="-1" aria-labelledby="imageZoomModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imageZoomModalLabel">Zoom Cover Buku</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="zoomedImage" src="" alt="Zoomed Cover" class="img-fluid" style="max-height: 80vh;">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
// Global book data
let currentBook = null;

// Function to show book detail modal
function showBookDetail(bookId) {
  // Fetch book data via AJAX
  fetch(`/member/books/${bookId}/detail`)
    .then(response => response.json())
    .then(data => {
      currentBook = data;
      
      // Populate modal fields
      document.getElementById('modalBookCover').src = data.cover_image_url;
      document.getElementById('modalBookTitle').textContent = data.judul;
      document.getElementById('modalBookCode').textContent = data.kode_buku;
      document.getElementById('modalBookIsbn').textContent = data.isbn || '-';
      document.getElementById('modalBookAuthor').textContent = data.pengarang;
      document.getElementById('modalBookPublisher').textContent = data.penerbit;
      document.getElementById('modalBookYear').textContent = data.tahun_terbit;
      document.getElementById('modalBookCategory').textContent = data.kategori || '-';
      document.getElementById('modalBookLocation').textContent = data.lokasi_rak || '-';
      document.getElementById('modalBookDescription').textContent = data.deskripsi || 'Tidak ada deskripsi';
      
      // Stock and status with badges
      const stockElement = document.getElementById('modalBookStock');
      const statusElement = document.getElementById('modalBookStatus');
      const borrowBtn = document.getElementById('modalBorrowBtn');
      
      stockElement.innerHTML = `<span class="badge ${data.stok > 0 ? 'bg-success' : 'bg-danger'}">${data.stok}</span>`;
      statusElement.innerHTML = `<span class="badge ${data.status === 'tersedia' ? 'bg-success' : data.status === 'dipinjam' ? 'bg-warning' : 'bg-danger'}">${data.status}</span>`;
      
      // Enable/disable borrow button
      if (data.stok > 0 && data.status === 'tersedia') {
        borrowBtn.disabled = false;
        borrowBtn.onclick = () => borrowBookFromModal();
      } else {
        borrowBtn.disabled = true;
        borrowBtn.onclick = null;
      }
      
      // Show modal
      const modal = new bootstrap.Modal(document.getElementById('bookDetailModal'));
      modal.show();
    })
    .catch(error => {
      console.error('Error fetching book details:', error);
      alert('Gagal memuat detail buku');
    });
}

// Function to zoom image
function zoomImage(imageSrc) {
  document.getElementById('zoomedImage').src = imageSrc;
  const modal = new bootstrap.Modal(document.getElementById('imageZoomModal'));
  modal.show();
}

// Function to borrow book from modal
function borrowBookFromModal() {
  if (currentBook) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/member/borrow/${currentBook.id}`;
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken;
    
    form.appendChild(csrfInput);
    document.body.appendChild(form);
    form.submit();
  }
}
</script>
