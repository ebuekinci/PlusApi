const yearEl = document.getElementById('year');
const brandEl = document.getElementById('brand');
const modelEl = document.getElementById('model');
const resultDiv = document.getElementById('result');
const priceSpan = document.getElementById('priceValue');

// Global değişken (Hesaplama motoru için fiyatı burada tutacağız)
window.currentBasePrice = 0;

// 1. ADIM: YIL DEĞİŞİNCE MARKALARI ÇEK
yearEl.addEventListener("change", async () => {
    console.log("Seçilen Yıl:", yearEl.value);
    brandEl.innerHTML = '<option disabled selected>Yükleniyor...</option>';

    const res = await fetch(`tsb.php?type=brand&yil=${yearEl.value}`);
    const data = await res.json();

    brandEl.innerHTML = '<option disabled selected>Marka Seçiniz</option>';
    if (data.Result) {
        data.Result.forEach(item => {
            brandEl.innerHTML += `<option value="${item.VehicleBrandId}">${item.Name}</option>`;
        });
    }
});

// 2. ADIM: MARKA DEĞİŞİNCE MODELLERİ ÇEK
brandEl.addEventListener("change", async () => {
    modelEl.innerHTML = '<option disabled selected>Yükleniyor...</option>';
    const res = await fetch(`tsb.php?type=model&yil=${yearEl.value}&brandId=${brandEl.value}`);
    const data = await res.json();

    modelEl.innerHTML = '<option disabled selected>Model Seçiniz</option>';
    if (data.Result) {
        data.Result.forEach(item => {
            modelEl.innerHTML += `<option value="${item.VehicleModelId}">${item.Name}</option>`;
        });
    }
});

// 3. ADIM: TSB'DEN KASKO DEĞERİNİ GETİR
async function calculate() {
    console.log("Fiyat sorgulanıyor, Model ID:", modelEl.value);

    try {
        const res = await fetch(`tsb.php?type=value&yil=${yearEl.value}&modelId=${modelEl.value}`);
        const data = await res.json();
        console.log("Fiyat Yanıtı:", data);

        if (data.Result && data.Result.Amount) {
            const fiyat = data.Result.Amount;

            // Fiyatı hafızaya al ve ekrana bas
            window.currentBasePrice = fiyat;
            priceSpan.innerText = new Intl.NumberFormat('tr-TR').format(fiyat) + " TL";
            resultDiv.style.display = 'block';

            // Ekspertiz panelini aç
            const expertPanel = document.getElementById('expert-panel');
            if(expertPanel) expertPanel.style.display = 'block';

        } else {
            alert("Kasko değeri alınamadı.");
        }
    } catch (err) {
        console.error("Hata:", err);
        alert("Sistem hatası oluştu.");
    }
}

// 4. ADIM: EKSPERTİZ TABLOSUNU OLUŞTUR
const parts = [
    { id: 'tavan', label: 'Tavan' },
    { id: 'kaput', label: 'Kaput' },
    { id: 'kapi_sol_on', label: 'Sol Ön Kapı' },
    { id: 'kapi_sol_arka', label: 'Sol Arka Kapı' },
    { id: 'kapi_sag_on', label: 'Sağ Ön Kapı' },
    { id: 'kapi_sag_arka', label: 'Sağ Arka Kapı' }
];

function setupExpertiseTable() {
    const tbody = document.getElementById('expertise-list');
    if(!tbody) return;

    tbody.innerHTML = ""; // Tekrarları önlemek için temizle
    parts.forEach(part => {
        tbody.innerHTML += `
            <tr>
                <td class="fw-medium">${part.label}</td>
                <td>
                    <select class="form-select form-select-sm exp-select" data-part="${part.id}">
                        <option value="orijinal">Orijinal</option>
                        <option value="lokal">Lokal Boyalı</option>
                        <option value="boyali">Boyalı</option>
                        <option value="degisen">Değişen</option>
                    </select>
                </td>
            </tr>
        `;
    });
}

// Sayfa hazır olduğunda tabloyu kur
document.addEventListener("DOMContentLoaded", setupExpertiseTable);

// 5. ADIM: FİNAL HESAPLAMA (calculator.php'ye gider)
async function finalCalculate() {
    const kmInput = document.getElementById('km-input');
    const marketInput = document.getElementById('market-status');

    if(!window.currentBasePrice || window.currentBasePrice === 0) {
        alert("Önce kasko değerini sorgulamalısınız.");
        return;
    }

    const km = kmInput ? kmInput.value : 0;
    const market = marketInput ? marketInput.value : 'normal';

    const expertiseData = {};
    document.querySelectorAll('.exp-select').forEach(sel => {
        expertiseData[sel.dataset.part] = sel.value;
    });

    const formData = new FormData();
    formData.append('base_price', window.currentBasePrice);
    formData.append('km', km);
    formData.append('market_status', market);
    formData.append('expertise', JSON.stringify(expertiseData));

    try {
        const res = await fetch('calculator.php', {
            method: 'POST',
            body: formData
        });

        const result = await res.json();

        if(result.status === 'success') {
            const finalPriceValue = document.getElementById('finalPriceValue');
            const finalResultDiv = document.getElementById('final-result');

            finalPriceValue.innerText = new Intl.NumberFormat('tr-TR').format(result.calculated_price) + " TL";
            finalResultDiv.style.display = 'block';
            finalResultDiv.scrollIntoView({ behavior: 'smooth' });
        }
    } catch (err) {
        console.error("Hesaplama hatası:", err);
    }
}
