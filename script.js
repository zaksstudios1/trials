/* script.js
   - search/filter
   - download limit (3 per 24 hours) stored in localStorage
   - simple download click simulation
*/

document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('searchInput');
  const searchBtn = document.getElementById('searchBtn');
  const cardsRow = document.getElementById('cardsRow');

  // simple search filter by data-title
  function filterCards() {
    const q = searchInput.value.trim().toLowerCase();
    const cards = document.querySelectorAll('#cardsRow .resource-card');
    cards.forEach(card => {
      const title = card.getAttribute('data-title').toLowerCase();
      card.parentElement.style.display = title.includes(q) ? '' : 'none';
    });
  }

  searchBtn.addEventListener('click', filterCards);
  searchInput.addEventListener('keyup', function(e){
    if(e.key === 'Enter') filterCards();
  });

  // DOWNLOAD LIMIT HANDLER
  const LIMIT = 3; // downloads per window
  const WINDOW_MS = 24 * 60 * 60 * 1000; // 24 hours ms
  const STORAGE_KEY = 'download_window';

  // initialize storage structure if missing
  function getDownloadState(){
    const raw = localStorage.getItem(STORAGE_KEY);
    if(!raw) {
      const obj = { start: Date.now(), count: 0, items: {} };
      localStorage.setItem(STORAGE_KEY, JSON.stringify(obj));
      return obj;
    }
    try {
      const obj = JSON.parse(raw);
      // if window expired, reset
      if(Date.now() - obj.start > WINDOW_MS){
        const reset = { start: Date.now(), count: 0, items: {} };
        localStorage.setItem(STORAGE_KEY, JSON.stringify(reset));
        return reset;
      }
      return obj;
    } catch(e){
      const obj = { start: Date.now(), count: 0, items: {} };
      localStorage.setItem(STORAGE_KEY, JSON.stringify(obj));
      return obj;
    }
  }

  function saveDownloadState(state){
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
  }

  function canDownload(){
    const st = getDownloadState();
    return st.count < LIMIT;
  }

  function recordDownload(resourceId){
    const st = getDownloadState();
    st.count += 1;
    st.items[resourceId] = (st.items[resourceId] || 0) + 1;
    saveDownloadState(st);
  }

  // attach event listeners to download buttons
  document.querySelectorAll('.download-btn').forEach(btn => {
    btn.addEventListener('click', function(){
      const resId = this.getAttribute('data-id') || 'unknown';
      if(!canDownload()){
        alert('You have reached the download limit (3 downloads) for the last 24 hours. Please try again later.');
        return;
      }

      // simulate a file download: create a blob or direct link - here we'll simulate
      // In real implementation replace with real file URL:
      recordDownload(resId);

      // show simple feedback and increment the visible download count (demo)
      const counter = this.closest('.resource-card').querySelector('.download-count');
      if(counter){
        // if value like "12k" keep it but show +1; for demo parse if numeric
        let val = counter.innerText;
        // try parse numeric, else append "+"
        const parsed = parseFloat(val.replace(/[^0-9\.]+/g,''));
        if(!isNaN(parsed)){
          const newVal = parsed + 1;
          counter.innerText = `${newVal}`;
        } else {
          counter.innerText = val + '+1';
        }
      }

      // Provide a simple fake download (text file)
      const content = `You downloaded resource ${resId} at ${new Date().toLocaleString()}`;
      const blob = new Blob([content], {type: 'text/plain'});
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = `${resId}.txt`;
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(a.href);
    });
  });

  // small behaviour: toggle sublist under pre-primary
  document.querySelectorAll('.toggle-sub').forEach(btn => {
    btn.addEventListener('click', function(){
      const ul = this.closest('li').querySelector('.sublist');
      if(ul.style.display === 'none' || getComputedStyle(ul).display === 'none'){
        ul.style.display = 'block';
        this.textContent = '-';
      } else {
        ul.style.display = 'none';
        this.textContent = '+';
      }
    });
  });

  // buy buttons
  document.querySelectorAll('.buy-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      alert('Payment flow not implemented in demo — integrate your payment gateway here.');
    });
  });

});
