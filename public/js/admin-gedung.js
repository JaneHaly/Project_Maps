const initialBuildings = [
      {
        id: 'area-parkir-ft',
        name: 'Area Parkir FT',
        campus: 'Kampus A',
        desc: 'Area parkir kendaraan roda dua dan roda empat di sisi utara Fakultas Teknik.',
        hasIndoor: false,
        facilities: []
      },
      {
        id: 'danau-unesa',
        name: 'Danau Unesa Ketintang',
        campus: 'Kampus A',
        desc: 'Area terbuka hijau dan jogging track di sekitar danau kampus.',
        hasIndoor: true,
        facilities: [
          { id: 'f-d1', name: 'Wi-Fi', icon: 'wifi' },
          { id: 'f-d2', name: 'Toilet', icon: 'bath' }
        ]
      },
      {
        id: 'fakultas-teknik',
        name: 'Fakultas Teknik',
        campus: 'Kampus A',
        desc: 'Gedung perkuliahan, laboratorium teknik, dan ruang seminar mahasiswa.',
        hasIndoor: true,
        facilities: [
          { id: 'f-ft1', name: 'Parkir', icon: 'bike' },
          { id: 'f-ft2', name: 'Wi-Fi', icon: 'wifi' },
          { id: 'f-ft3', name: 'Masjid', icon: 'moon-star' },
          { id: 'f-ft4', name: 'Toilet', icon: 'bath' }
        ]
      },
      {
        id: 'food-court-g1',
        name: 'Food Court G1',
        campus: 'Kampus A',
        desc: 'Pusat kuliner kampus dengan 12 tenant makanan dan minuman.',
        hasIndoor: true,
        facilities: []
      },
      {
        id: 'gedung-a1',
        name: 'Gedung A1 · Rektorat',
        campus: 'Kampus A',
        desc: 'Pusat layanan administrasi akademik dan auditorium utama.',
        hasIndoor: true,
        facilities: [
          { id: 'f-a1', name: 'Parkir', icon: 'bike' },
          { id: 'f-a2', name: 'Wi-Fi', icon: 'wifi' },
          { id: 'f-a3', name: 'Akses Disabilitas', icon: 'accessibility' }
        ]
      },
      {
        id: 'masjid-campus',
        name: 'Masjid Campus',
        campus: 'Kampus A',
        desc: 'Masjid utama kampus dengan area wudhu dan ruang kajian.',
        hasIndoor: false,
        facilities: [
          { id: 'f-m1', name: 'Masjid', icon: 'moon-star' },
          { id: 'f-m2', name: 'Parkir', icon: 'bike' }
        ]
      }
    ];

    let buildings = JSON.parse(JSON.stringify(initialBuildings));
    let selectedId = 'fakultas-teknik';
    let editingFacilityId = null;

    function getSelected() {
      return buildings.find(b => b.id === selectedId);
    }

    function renderBuildingList() {
      const q = (document.getElementById('building-search').value || '').toLowerCase();
      const filtered = buildings.filter(b => b.name.toLowerCase().includes(q));
      document.getElementById('building-count').textContent = `${filtered.length} gedung`;

      const container = document.getElementById('building-list');
      container.innerHTML = filtered.map(b => {
        const isActive = b.id === selectedId;
        const borderCls = isActive ? 'border-accent ring-1 ring-accent/20 bg-surface' : 'border-border bg-surface hover:border-accent';
        const facCount = b.facilities.length > 0 ? `${b.facilities.length} fasilitas` : 'Belum ada fasilitas';
        return `
          <button
            type="button"
            onclick="selectBuilding('${b.id}')"
            class="w-full text-left rounded-lg border ${borderCls} p-gutter-md flex flex-col gap-gutter-xs transition-colors duration-state-change"
          >
            <div class="flex items-start justify-between gap-gutter-sm w-full">
              <span data-design-text-token="title-md" class="font-title text-title-md text-on-surface text-balance">${b.name}</span>
            </div>
            <div class="flex items-center justify-between gap-gutter-sm w-full">
              <span data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted">${b.campus}</span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-muted tabular-nums">${facCount}</span>
            </div>
          </button>
        `;
      }).join('');
    }

    function selectBuilding(id) {
      selectedId = id;
      editingFacilityId = null;
      hideToast();
      renderBuildingList();
      populateEditor();
    }

    function populateEditor() {
      const b = getSelected();
      if (!b) return;
      document.getElementById('editor-heading').textContent = b.name || 'Gedung Tanpa Nama';

      document.getElementById('input-name').value = b.name;
        document.getElementById('input-desc').value = b.desc;
      document.getElementById('input-indoor').checked = b.hasIndoor;

      renderFacilities();
    }

    function updateDraftName(val) {
      const b = getSelected();
      b.name = val;
      document.getElementById('editor-heading').textContent = val || 'Gedung Tanpa Nama';
    }

    function updateDraftField(field, val) {
      const b = getSelected();
      b[field] = val;
    }

    function renderFacilities() {
      const b = getSelected();
      const countEl = document.getElementById('facility-count-badge');
      countEl.textContent = `${b.facilities.length} fasilitas`;

      const listEl = document.getElementById('facility-list');
      if (b.facilities.length === 0) {
        listEl.innerHTML = `
          <div class="p-gutter-xl rounded-md bg-background border border-dashed border-border-strong text-center flex flex-col items-center gap-gutter-sm">
            <i data-lucide="inbox" class="w-6 h-6 text-on-surface-muted"></i>
            <p data-design-text-token="body-md" class="text-body-md text-on-surface-muted">Belum ada fasilitas terdaftar untuk gedung ini.</p>
          </div>
        `;
        if (window.lucide) lucide.createIcons();
        return;
      }

      listEl.innerHTML = b.facilities.map(f => {
        const isEditing = editingFacilityId === f.id;
        return `
          <div class="flex items-center justify-between gap-gutter-md p-gutter-md rounded-md bg-background border border-border">
            <div class="flex items-center gap-gutter-md flex-1 min-w-0">
              <div class="w-10 h-10 rounded-md bg-surface border border-border text-primary flex items-center justify-center shrink-0">
                <i data-lucide="${f.icon}" class="w-5 h-5"></i>
              </div>
              ${isEditing ? `
                <input
                  id="edit-fac-input-${f.id}"
                  type="text"
                  value="${f.name}"
                  class="flex-1 h-10 px-gutter-md rounded-sm bg-surface border border-accent text-body-md text-on-surface focus:ring-2 focus:ring-accent/20"
                />
              ` : `
                <div class="min-w-0">
                  <span data-design-text-token="title-md" class="block font-title text-title-md text-on-surface truncate">${f.name}</span>
                  <span data-design-text-token="body-sm" class="block text-body-sm text-on-surface/75">Aktif di peta &amp; daftar gedung</span>
                </div>
              `}
            </div>

            <div class="flex items-center gap-gutter-xs shrink-0">
              ${isEditing ? `
                <button
                  type="button"
                  onclick="saveFacilityName('${f.id}')"
                  class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded-sm bg-primary text-on-primary hover:bg-primary/90"
                >
                  <i data-lucide="check" class="w-4 h-4"></i>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Simpan</span>
                </button>
                <button
                  type="button"
                  onclick="cancelEditFacility()"
                  class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded-sm bg-surface border border-border text-on-surface hover:bg-background"
                >
                  <span data-design-text-token="label-md" class="font-label text-label-md">Batal</span>
                </button>
              ` : `
                <button
                  type="button"
                  onclick="startEditFacility('${f.id}')"
                  class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded-sm bg-surface border border-border text-primary hover:bg-accent-container/40 transition-colors duration-state-change"
                >
                  <i data-lucide="pencil" class="w-4 h-4"></i>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Edit</span>
                </button>
                <button
                  type="button"
                  onclick="deleteFacility('${f.id}')"
                  class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded-sm bg-surface border border-border text-error hover:bg-error-container transition-colors duration-state-change"
                >
                  <i data-lucide="trash-2" class="w-4 h-4"></i>
                  <span data-design-text-token="label-md" class="font-label text-label-md">Hapus</span>
                </button>
              `}
            </div>
          </div>
        `;
      }).join('');

      if (window.lucide) lucide.createIcons();
    }

    function toggleAddFacilityForm(force) {
      const panel = document.getElementById('add-facility-panel');
      if (typeof force === 'boolean') {
        panel.classList.toggle('hidden', !force);
      } else {
        panel.classList.toggle('hidden');
      }
      if (!panel.classList.contains('hidden')) {
        document.getElementById('new-facility-name').focus();
      }
    }

    function addFacility() {
      const input = document.getElementById('new-facility-name');
      const iconSelect = document.getElementById('new-facility-icon');
      const name = input.value.trim();
      if (!name) return;

      const b = getSelected();
      b.facilities.push({
        id: 'f-' + Date.now(),
        name,
        icon: iconSelect.value
      });
      input.value = '';
      renderFacilities();
      renderBuildingList();
    }

    function startEditFacility(fid) {
      editingFacilityId = fid;
      renderFacilities();
      const inp = document.getElementById(`edit-fac-input-${fid}`);
      if (inp) inp.focus();
    }

    function saveFacilityName(fid) {
      const inp = document.getElementById(`edit-fac-input-${fid}`);
      if (!inp) return;
      const newName = inp.value.trim();
      if (!newName) return;
      const b = getSelected();
      const target = b.facilities.find(f => f.id === fid);
      if (target) target.name = newName;
      editingFacilityId = null;
      renderFacilities();
    }

    function cancelEditFacility() {
      editingFacilityId = null;
      renderFacilities();
    }

    function deleteFacility(fid) {
      const b = getSelected();
      b.facilities = b.facilities.filter(f => f.id !== fid);
      renderFacilities();
      renderBuildingList();
    }

    function saveBuildingChanges() {
      renderBuildingList();
      const toast = document.getElementById('save-toast');
      const b = getSelected();
      document.getElementById('save-toast-text').textContent = `Perubahan pada "${b.name}" berhasil disimpan.`;
      toast.classList.remove('hidden');
      toast.classList.add('flex');
    }

    function hideToast() {
      const toast = document.getElementById('save-toast');
      toast.classList.add('hidden');
      toast.classList.remove('flex');
    }

    function resetCurrentBuilding() {
      const orig = initialBuildings.find(b => b.id === selectedId);
      if (!orig) return;
      const idx = buildings.findIndex(b => b.id === selectedId);
      buildings[idx] = JSON.parse(JSON.stringify(orig));
      editingFacilityId = null;
      hideToast();
      renderBuildingList();
      populateEditor();
    }

    function toggleCampusMenu() {
      document.getElementById('campus-menu').classList.toggle('hidden');
    }

    function selectCampus(name) {
      document.getElementById('campus-label').textContent = name;
      document.getElementById('campus-menu').classList.add('hidden');
      try { localStorage.setItem('campusmap_campus', name); } catch (e) {}
    }

    document.addEventListener('DOMContentLoaded', () => {
      try {
        const saved = localStorage.getItem('campusmap_campus');
        if (saved) document.getElementById('campus-label').textContent = saved;
      } catch (e) {}
      renderBuildingList();
      populateEditor();
      if (window.lucide) lucide.createIcons();
    });

const mobileBuildings = {
      'fakultas-teknik': {
        name: 'Fakultas Teknik',
        campus: 'Kampus A',
        desc: 'Gedung perkuliahan, laboratorium teknik, dan ruang seminar mahasiswa.',
        facilities: [
          { id: 'mf1', name: 'Parkir', icon: 'bike' },
          { id: 'mf2', name: 'Wi-Fi', icon: 'wifi' },
          { id: 'mf3', name: 'Masjid', icon: 'moon-star' },
          { id: 'mf4', name: 'Toilet', icon: 'bath' }
        ]
      },
      'food-court-g1': {
        name: 'Food Court G1',
        campus: 'Kampus A',
        desc: 'Pusat kuliner kampus dengan 12 tenant makanan dan minuman.',
        facilities: []
      },
      'gedung-a1': {
        name: 'Gedung A1 · Rektorat',
        campus: 'Kampus A',
        desc: 'Pusat layanan administrasi akademik dan auditorium utama.',
        facilities: [
          { id: 'ma1', name: 'Parkir', icon: 'bike' },
          { id: 'ma2', name: 'Wi-Fi', icon: 'wifi' }
        ]
      },
      'area-parkir-ft': {
        name: 'Area Parkir FT',
        campus: 'Kampus A',
        desc: 'Area parkir kendaraan roda dua dan roda empat.',
        facilities: []
      },
      'danau-unesa': {
        name: 'Danau Unesa Ketintang',
        campus: 'Kampus A',
        desc: 'Area terbuka hijau dan jogging track.',
        facilities: [{ id: 'md1', name: 'Wi-Fi', icon: 'wifi' }]
      },
      'masjid-campus': {
        name: 'Masjid Campus',
        campus: 'Kampus A',
        desc: 'Masjid utama kampus.',
        facilities: [{ id: 'mm1', name: 'Masjid', icon: 'moon-star' }]
      }
    };

    let currentKey = 'fakultas-teknik';
    let mEditId = null;

    function selectMobileBuilding(key) {
      currentKey = key;
      mEditId = null;
      const b = mobileBuildings[key];
      document.getElementById('m-name').value = b.name;
      document.getElementById('m-desc').value = b.desc;
      renderMobileFacilities();
    }

    function renderMobileFacilities() {
      const b = mobileBuildings[currentKey];
      document.getElementById('m-fac-count').textContent = `${b.facilities.length} fasilitas`;
      const el = document.getElementById('m-fac-list');
      if (b.facilities.length === 0) {
        el.innerHTML = `<p data-design-text-token="body-sm" class="text-body-sm text-on-surface-muted py-gutter-md text-center">Belum ada fasilitas tersedia.</p>`;
        return;
      }
      el.innerHTML = b.facilities.map(f => {
        const editing = mEditId === f.id;
        return `
          <div class="flex items-center justify-between gap-gutter-sm p-gutter-sm rounded-md bg-background border border-border">
            <div class="flex items-center gap-gutter-sm flex-1 min-w-0">
              <div class="w-9 h-9 rounded-sm bg-surface border border-border text-primary flex items-center justify-center shrink-0">
                <i data-lucide="${f.icon}" class="w-4 h-4"></i>
              </div>
              ${editing ? `
                <input id="m-edit-inp-${f.id}" type="text" value="${f.name}" class="flex-1 h-9 px-gutter-sm rounded-sm bg-surface border border-accent text-body-md" />
              ` : `
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface truncate">${f.name}</span>
              `}
            </div>
            <div class="flex items-center gap-gutter-xs shrink-0">
              ${editing ? `
                <button type="button" onclick="saveMobileFacility('${f.id}')" class="p-gutter-sm rounded-sm bg-primary text-on-primary" aria-label="Simpan nama fasilitas">
                  <i data-lucide="check" class="w-4 h-4"></i>
                </button>
              ` : `
                <button type="button" onclick="editMobileFacility('${f.id}')" class="p-gutter-sm rounded-sm bg-surface border border-border text-primary" aria-label="Edit nama fasilitas">
                  <i data-lucide="pencil" class="w-4 h-4"></i>
                </button>
                <button type="button" onclick="deleteMobileFacility('${f.id}')" class="p-gutter-sm rounded-sm bg-surface border border-border text-error" aria-label="Hapus fasilitas">
                  <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
              `}
            </div>
          </div>
        `;
      }).join('');
      if (window.lucide) lucide.createIcons();
    }

    function toggleMobileAdd() {
      document.getElementById('m-add-panel').classList.toggle('hidden');
    }

    function addMobileFacility() {
      const inp = document.getElementById('m-new-fac');
      const icon = document.getElementById('m-new-icon').value;
      const name = inp.value.trim();
      if (!name) return;
      mobileBuildings[currentKey].facilities.push({ id: 'mf-' + Date.now(), name, icon });
      inp.value = '';
      renderMobileFacilities();
    }

    function editMobileFacility(id) {
      mEditId = id;
      renderMobileFacilities();
    }

    function saveMobileFacility(id) {
      const inp = document.getElementById(`m-edit-inp-${id}`);
      if (!inp || !inp.value.trim()) return;
      const fac = mobileBuildings[currentKey].facilities.find(f => f.id === id);
      if (fac) fac.name = inp.value.trim();
      mEditId = null;
      renderMobileFacilities();
    }

    function deleteMobileFacility(id) {
      mobileBuildings[currentKey].facilities = mobileBuildings[currentKey].facilities.filter(f => f.id !== id);
      renderMobileFacilities();
    }

    function saveMobileChanges() {
      const b = mobileBuildings[currentKey];
      b.name = document.getElementById('m-name').value;
      b.desc = document.getElementById('m-desc').value;
      const toast = document.getElementById('m-save-toast');
      document.getElementById('m-toast-text').textContent = `Perubahan "${b.name}" disimpan.`;
      toast.classList.remove('hidden');
      toast.classList.add('flex');
    }

    document.addEventListener('DOMContentLoaded', () => {
      selectMobileBuilding('fakultas-teknik');
      if (window.lucide) lucide.createIcons();
    });
