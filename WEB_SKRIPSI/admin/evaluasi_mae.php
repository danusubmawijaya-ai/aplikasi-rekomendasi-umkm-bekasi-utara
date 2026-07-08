<?php
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../classes/CollaborativeFiltering.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../access_denied.php");
    exit();
}

$cf = new CollaborativeFiltering($conn);
$mae_result = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'calculate_mae') {
    $mae_result = $cf->calculateMAE();
}

$page_title = 'Evaluasi MAE';
require_once 'layout_header.php';
?>

<script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<div class="page-header">
    <h1 class="page-title"><i class="fas fa-chart-bar"></i> Evaluasi MAE</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Evaluasi Mean Absolute Error (MAE)</h5>
            </div>
            <div class="card-body">
                <p class="text-muted" style="margin-bottom: 20px;">
                    Evaluasi akurasi sistem rekomendasi menggunakan User-Based Collaborative Filtering dengan Cosine Similarity.
                </p>

                <form method="POST" class="mb-4">
                    <input type="hidden" name="action" value="calculate_mae">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-calculator"></i> Hitung MAE
                    </button>
                </form>

                <?php if ($mae_result !== null): ?>
                <div class="alert alert-success">
                    <strong><i class="fas fa-check-circle"></i> Evaluasi MAE selesai</strong>
                </div>

                <div style="background: #f8f9fa; padding: 24px; border-radius: 12px; border-left: 5px solid var(--primary-color);">
                    <h6 style="font-weight: 600; color: var(--dark-color); margin-bottom: 16px;">Hasil Evaluasi:</h6>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div style="background: white; padding: 16px; border-radius: 8px; border: 1px solid #e0e0e0;">
                            <p style="color: #999; font-size: 0.9rem; margin-bottom: 8px;">Mean Absolute Error (MAE)</p>
                            <h3 style="color: var(--primary-color); margin: 0; font-weight: 700;">
                                <?php echo number_format($mae_result, 4); ?>
                            </h3>
                        </div>
                        
                        <div style="background: white; padding: 16px; border-radius: 8px; border: 1px solid #e0e0e0;">
                            <p style="color: #999; font-size: 0.9rem; margin-bottom: 8px;">Interpretasi</p>
                            <p style="margin: 0; font-size: 0.95rem;">
                                <?php 
                                if ($mae_result <= 0.5) {
                                    echo '<span style="color: #16a34a; font-weight: 600;">Sangat Baik</span> - Error ≤ 0.5 bintang';
                                } elseif ($mae_result <= 1.0) {
                                    echo '<span style="color: #3b82f6; font-weight: 600;">Baik</span> - Error ≤ 1.0 bintang';
                                } else {
                                    echo '<span style="color: #f59e0b; font-weight: 600;">Cukup</span> - Error > 1.0 bintang';
                                }
                                ?>
                            </p>
                        </div>
                    </div>

                    <div style="margin-top: 16px; padding: 12px; background: #e8f5e9; border-radius: 8px; border-left: 4px solid #16a34a;">
                        <p style="margin: 0 0 8px 0; color: #1b5e20; font-size: 0.9rem; font-weight: 600;">Rumus Perhitungan:</p>
                        <div style="background: white; padding: 12px; border-radius: 6px; border: 1px solid #a5d6a7; overflow-x: auto;">
                            <p style="margin: 0; color: #1b5e20; font-size: 0.95rem; text-align: center; line-height: 2;">
                                $\text{MAE} = \frac{1}{n} \times \sum_{i=1}^{n} |p_i - r_i|$
                            </p>
                            <p style="margin: 8px 0 0 0; color: #558b2f; font-size: 0.8rem; text-align: center;">
                                Dimana: <em>p<sub>i</sub></em> = Predicted Rating, <em>r<sub>i</sub></em> = Actual Rating, <em>n</em> = Total Rating
                            </p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Metode Evaluasi</h5>
            </div>
            <div class="card-body">
                <div style="margin-bottom: 16px;">
                    <p style="font-size: 0.9rem; color: #999; margin-bottom: 8px;"><strong>Teknik CF:</strong></p>
                    <p style="color: var(--dark-color); margin: 0;">User-Based Collaborative Filtering</p>
                </div>

                <div style="margin-bottom: 16px;">
                    <p style="font-size: 0.9rem; color: #999; margin-bottom: 8px;"><strong>Perhitungan Similarity:</strong></p>
                    <p style="color: var(--dark-color); margin: 0;">Cosine Similarity</p>
                </div>

                <div style="margin-bottom: 16px;">
                    <p style="font-size: 0.9rem; color: #999; margin-bottom: 8px;"><strong>Prediksi Rating:</strong></p>
                    <div style="background: white; padding: 12px; border-radius: 8px; border: 1px solid #e0e0e0; overflow-x: auto;">
                        <p style="margin: 0; color: var(--dark-color); font-size: 0.9rem; text-align: center; line-height: 1.8;">
                            $P(u,i) = \frac{\sum_{v} \text{Sim}(u,v) \times r(v,i)}{\sum_{v}|\text{Sim}(u,v)|}$
                        </p>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <p style="font-size: 0.9rem; color: #999; margin-bottom: 8px;"><strong>Metrik Evaluasi:</strong></p>
                    <p style="color: var(--dark-color); margin: 0;">Mean Absolute Error (MAE)</p>
                </div>

                <div style="padding: 12px; background: #e8f5e9; border-radius: 8px; border-left: 4px solid #16a34a;">
                    <p style="margin: 0; color: #1b5e20; font-size: 0.85rem;">
                        <i class="fas fa-info-circle"></i> Evaluasi membandingkan semua prediksi rating dengan rating sebenarnya.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>
