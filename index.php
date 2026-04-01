<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Araç Kasko Değeri Sorgulama</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Sora:wght@600;700&display=swap" rel="stylesheet">
  
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="glass-card">
                <h2 class="text-center mb-4">Kasko Değeri Sorgula</h2>

                <form id="kaskoForm">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Araç Yılı</label>
                        <select class="form-select" id="year">
                            <option selected disabled>Yıl Seçiniz</option>
                            <option>2024</option>
                            <option>2023</option>
                            <option>2022</option>
                              <option>2021</option>
                                <option>2020</option>
                                  <option>2019</option>
                                    <option>2018</option>
                                      <option>2017</option>
                                        <option>2016</option>
                                          <option>2015</option>
                                            <option>2014</option>
                                              <option>20213</option>
                                                <option>2012</option>
                                                  <option>2011</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Marka</label>
                        <select class="form-select" id="brand">
                            <option selected disabled>Marka Seçiniz</option>
                            <option>Fiat</option>
                            <option>Renault</option>
                            <option>Volkswagen</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Model</label>
                        <select class="form-select" id="model">
                            <option selected disabled>Model Seçiniz</option>
                            <option>Egea</option>
                            <option>Clio</option>
                            <option>Golf</option>
                        </select>
                    </div>

                    <button type="button" onclick="calculate()" class="btn btn-calculate w-100 mt-2">
                        Değeri Göster
                    </button>
                </form>

                <div id="result" class="result-box">
                    <small class="text-muted d-block">Tahmini Kasko Değeri</small>
                    <span class="fs-4 fw-bold text-dark" id="priceValue">1.250.000 TL</span>
                </div>
            </div>
        </div>
    </div>
</div>


<div id="expert-panel" class="glass-card mt-4" style="display:none;">
    <h4 class="mb-3">2. Adım: Araç Detaylarını Giriniz</h4>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-medium">Araç Kilometresi (KM)</label>
            <input type="number" id="km-input" class="form-control" placeholder="Örn: 45000">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-medium">Piyasa Satış Hızı</label>
            <select id="market-status" class="form-select">
                <option value="fast">Hızlı Satılır (Fiat, Renault vb.)</option>
                <option value="normal" selected>Normal (VW, Toyota vb.)</option>
                <option value="slow">Yavaş Satılır (Chevrolet, Tata vb.)</option>
            </select>
        </div>
    </div>

    <hr>
    <h5 class="mb-3">Ekspertiz Durumu</h5>
    <div class="table-responsive">
        <table class="table table-borderless align-middle">
            <thead>
                <tr class="text-muted small">
                    <th>Bölge</th>
                    <th>Durum</th>
                </tr>
            </thead>
            <tbody id="expertise-list">
                </tbody>
        </table>
    </div>

    <button type="button" onclick="finalCalculate()" class="btn btn-dark w-100 mt-3 p-3 fw-bold">
        Piyasa Değerini Hesapla
    </button>
</div>

<div id="final-result" class="result-box mt-4" style="border-left-color: #2ecc71;">
    <small class="text-muted d-block">Hesaplanan Tahmini Piyasa Değeri</small>
    <span class="fs-3 fw-bold text-success" id="finalPriceValue">0 TL</span>
</div>

<script src="api.js">

</script>

</body>
</html>
