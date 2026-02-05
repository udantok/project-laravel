 $table->integer('nis')->unique();
            $table->foreingId('id_kelas')->constrained('kelas');
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L','P']);
            $table->string('alamat');
            $table->string('no_telp');