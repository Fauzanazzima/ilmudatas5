import sys
import pandas as pd
import joblib
import os

# Fungsi Pintar: Deteksi otomatis delimiter (koma atau titik koma)
def load_data(file_path):
    try:
        # Coba baca dengan standar CSV (koma)
        df = pd.read_csv(file_path)
        # Jika hasilnya aneh (cuma 1 kolom), berarti salah delimiter
        if df.shape[1] <= 1:
            df = pd.read_csv(file_path, sep=';')
        return df
    except:
        # Fallback terakhir: paksa baca titik koma
        return pd.read_csv(file_path, sep=';')

def main():
    # Validasi argumen dari PHP
    if len(sys.argv) < 5:
        print("Error: Argumen kurang. Usage: predict.py <input> <model> <scaler> <output>")
        sys.exit(1)

    input_csv = sys.argv[1]
    model_path = sys.argv[2]
    scaler_path = sys.argv[3]
    output_csv = sys.argv[4]

    # Validasi file fisik
    if not os.path.exists(input_csv):
        print(f"Error: Dataset input tidak ditemukan di {input_csv}")
        sys.exit(1)
    if not os.path.exists(model_path):
        print(f"Error: File Model (.pkl) tidak ditemukan di {model_path}")
        sys.exit(1)
    if not os.path.exists(scaler_path):
        print(f"Error: File Scaler (.pkl) tidak ditemukan di {scaler_path}")
        sys.exit(1)

    try:
        # 1. Load Data (Smart Load)
        df = load_data(input_csv)
        
        # 2. Filter Kolom (PENTING!)
        # Hanya ambil kolom fitur yang dilatih. Kolom lain (seperti 'Result') akan diabaikan.
        required_cols = ['Age', 'Gender', 'Heart rate', 'Systolic blood pressure', 
                         'Diastolic blood pressure', 'Blood sugar', 'CK-MB', 'Troponin']
        
        # Cek apakah ada kolom wajib yang hilang
        missing_cols = [col for col in required_cols if col not in df.columns]
        if missing_cols:
            print(f"Error: Dataset tidak valid. Kolom berikut hilang: {', '.join(missing_cols)}")
            sys.exit(1)
            
        # Ambil data bersih
        X = df[required_cols]

        # 3. Load Model & Scaler
        scaler = joblib.load(scaler_path)
        model = joblib.load(model_path)

        # 4. Preprocessing & Prediksi
        X_scaled = scaler.transform(X)
        predictions = model.predict(X_scaled)

        # 5. Simpan Hasil
        # Masukkan hasil prediksi ke kolom pertama dataset asli
        df.insert(0, 'Prediction', predictions)
        
        # Simpan ke CSV baru (output)
        df.to_csv(output_csv, index=False)
        
        print("Prediksi sukses!")

    except Exception as e:
        # Tangkap error Python dan kirim ke PHP
        print(f"Python Error: {str(e)}")
        sys.exit(1)

if __name__ == "__main__":
    main()