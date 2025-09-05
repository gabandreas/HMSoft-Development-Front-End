<x-navdash></x-navdash>

<div class="container" style="padding-top: 75px; margin-bottom: 5vh;">
    <div class="row mt-4">
        <div class="col-12 text-center">
            <h2><b>Modul</b></h2>
        </div>
    </div>
    <form id="create-modul" action="#" method="POST" onsubmit="return checkPost()">
        @csrf 
        <div class="row">
            <div class="dropdown-item1">    
                @foreach ($result['payload']['Menu'] as $menu)
                    @if (isset($menu['group']) && $menu['group'] === 'ADMIN')
                        @continue
                    @endif
                    <div class="checkbox-label mb-2">
                        <input type="checkbox" id="{{ $menu['name'] }}" name="menu[]" value="{{ $menu['name'] }}" onchange="toggleAllCheckboxes(this)" data-parent="true">
                        <label for="{{ $menu['name'] }}">{{ $menu['name'] }}</label>
                    </div>
                    @if (!empty($menu['subMenu']))
                        <ul class="nested-menu">
                            @foreach ($menu['subMenu'] as $subMenu)
                                @if (isset($subMenu['group']) && $subMenu['group'] === 'admin')
                                    @continue
                                @endif
                                <div class="checkbox-label mr-1">
                                    <input type="checkbox" id="{{ $subMenu['name'] }}" name="subMenu[]" value="{{ $subMenu['name'] }}" class="nested-checkbox" onchange="toggleCheckboxes(this)" data-parent="{{ $menu['name'] }}" data-child="true">
                                    <label for="{{ $subMenu['name'] }}">{{ $subMenu['name'] }}</label>
                                </div>
                                @if (!empty($subMenu['subMenu']))
                                    <ul class="nested-menu">
                                        @foreach ($subMenu['subMenu'] as $subSubMenu)
                                            @if (isset($subSubMenu['group']) && $subSubMenu['group'] === 'admin')
                                                @continue
                                            @endif
                                            <div class="checkbox-label mb-2">
                                                <input type="checkbox" id="{{ $subSubMenu['id'] }}" name="subSubMenu[]" value="{{ $subSubMenu['name'] }}" class="nested-checkbox1" data-parent="{{ $subMenu['name'] }}" data-child="true" @if (in_array($subSubMenu['id'], session('checked_ids', []))) checked @endif>
                                                <label for="{{ $subSubMenu['name'] }}">{{ $subSubMenu['name'] }}</label>
                                            </div>
                                            @if (!empty($subSubMenu['subMenu']))
                                                <ul class="nested-menu">
                                                    @foreach ($subSubMenu['subMenu'] as $subSubSubMenu)
                                                        @if (isset($subSubSubMenu['group']) && $subSubSubMenu['group'] === 'admin')
                                                            @continue
                                                        @endif
                                                        <div class="checkbox-label mb-2">
                                                            <input type="checkbox" id="{{ $subSubSubMenu['id'] }}" name="subSubSubMenu[]" value="{{ $subSubSubMenu['name'] }}" class="nested-checkbox2" onchange="toggleCheckboxesSubSubMenu(this)" data-parent="{{ $subSubMenu['name'] }}" data-child="true" @if (in_array($subSubSubMenu['id'], session('checked_ids', []))) checked @endif>
                                                            <label for="{{ $subSubSubMenu['name'] }}">{{ $subSubSubMenu['name'] }}</label>
                                                        </div>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                @endforeach
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <button type="submit" name="SIMPAN" class="btn btn-simpan-ijo-lg ml-2 mr-2">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>


<script>
    function toggleAllCheckboxes(element) {
        // Menemukan semua checkbox terkait, termasuk submenu dan sub-submenu
        const checkboxes = document.querySelectorAll(`[data-parent="${element.id}"], [data-parent="${element.id}"] ~ .nested-menu input[type="checkbox"]`);
        
        checkboxes.forEach((checkbox) => {
            // Atur default ke checkbox ID 46 jika checkbox ID 46 atau 47 terlibat
            if (checkbox.id == 46 || checkbox.id == 47) {
                if (element.checked) {
                    document.getElementById(46).checked = true; // Pastikan ID 46 di-checklist
                    document.getElementById(47).checked = false; // Pastikan ID 47 tidak di-checklist
                } else {
                    // Jika parent di-uncheck, ID 46 juga ikut di-uncheck
                    document.getElementById(46).checked = false;
                    document.getElementById(47).checked = false; // Tambahan untuk konsistensi
                }
            } else {
                checkbox.checked = element.checked;
            }

            // Rekursif untuk submenu
            if (checkbox.closest('.nested-menu')) {
                const nestedCheckboxes = checkbox.closest('.nested-menu').querySelectorAll('input[type="checkbox"]');
                nestedCheckboxes.forEach((nestedCheckbox) => {
                    if (nestedCheckbox.id == 46 || nestedCheckbox.id == 47) {
                        if (element.checked) {
                            document.getElementById(46).checked = true;
                            document.getElementById(47).checked = false;
                        } else {
                            document.getElementById(46).checked = false;
                            document.getElementById(47).checked = false;
                        }
                    } else {
                        nestedCheckbox.checked = element.checked;
                    }
                });
            }
        });
    }

    function toggleCheckboxes(element) {
        // Menemukan semua checkbox yang secara langsung terkait dengan checkbox ini
        const checkboxes = document.querySelectorAll(`[data-parent="${element.id}"]`);
        
        checkboxes.forEach((checkbox) => {
            if (checkbox.id == 46 || checkbox.id == 47) {
                if (element.checked) {
                    document.getElementById(46).checked = true; // Pastikan ID 46 di-checklist
                    document.getElementById(47).checked = false; // Pastikan ID 47 tidak di-checklist
                } else {
                    // Jika parent di-uncheck, ID 46 juga ikut di-uncheck
                    document.getElementById(46).checked = false;
                    document.getElementById(47).checked = false; // Tambahan untuk konsistensi
                }
            } else {
                checkbox.checked = element.checked;
            }

            // Rekursif untuk submenu
            if (checkbox.closest('.nested-menu')) {
                const nestedCheckboxes = document.querySelectorAll(`[data-parent="${checkbox.id}"]`);
                nestedCheckboxes.forEach((nestedCheckbox) => {
                    if (nestedCheckbox.id == 46 || nestedCheckbox.id == 47) {
                        if (element.checked) {
                            document.getElementById(46).checked = true;
                            document.getElementById(47).checked = false;
                        } else {
                            document.getElementById(46).checked = false;
                            document.getElementById(47).checked = false;
                        }
                    } else {
                        nestedCheckbox.checked = element.checked;
                    }
                });
            }

        });
    }

    function toggleCheckboxesSubSubMenu(element){
          const nestedCheckboxes = document.querySelectorAll(`[data-parent="${checkbox.id}"]`);
                nestedCheckboxes.forEach((nestedCheckbox) => {
                    if (nestedCheckbox.id == 46 || nestedCheckbox.id == 47) {
                        if (element.checked) {
                            document.getElementById(46).checked = true;
                            document.getElementById(47).checked = false;
                        } else {
                            document.getElementById(46).checked = false;
                            document.getElementById(47).checked = false;
                        }
                    } else {
                        nestedCheckbox.checked = element.checked;
                    }
                });
    }

    // Tambahkan fitur single selection
    document.addEventListener('DOMContentLoaded', () => {
        const checkboxes = [46, 47]; // Daftar ID checkbox yang ingin diatur
        
        checkboxes.forEach(id => {
            const checkbox = document.getElementById(id);
            if (checkbox) {
                checkbox.addEventListener('change', function () {
                    // Jika checkbox ini di-check
                    if (this.checked) {
                        // Disable semua checkbox lain dalam daftar
                        checkboxes.forEach(otherId => {
                            if (otherId !== id) {
                                const otherCheckbox = document.getElementById(otherId);
                                if (otherCheckbox) {
                                    otherCheckbox.checked = false;
                                    otherCheckbox.disabled = true;
                                }
                            }
                        });
                    } else {
                        // Jika checkbox ini di-uncheck, aktifkan semua checkbox
                        checkboxes.forEach(otherId => {
                            const otherCheckbox = document.getElementById(otherId);
                            if (otherCheckbox) {
                                otherCheckbox.disabled = false;
                            }
                        });
                    }
                });
            }
        });
    });

    function checkPost(action) {
        $('.message').html('<div class="alert alert-info">Please wait...</div>').show();
        // console.log('masuk')
    }
</script>



