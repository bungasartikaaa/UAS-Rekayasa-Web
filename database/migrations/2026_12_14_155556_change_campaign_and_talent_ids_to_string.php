
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        DB::statement('ALTER TABLE campaign_talent DROP FOREIGN KEY campaign_talent_id_campaign_foreign');
        DB::statement('ALTER TABLE campaign_talent DROP FOREIGN KEY campaign_talent_id_talent_foreign');
        DB::statement('ALTER TABLE campaign_talent DROP PRIMARY KEY');

        // Ubah ID talent menjadi VARCHAR dan hilangkan AUTO_INCREMENT.
        DB::statement('
            ALTER TABLE talents
            MODIFY id_talent VARCHAR(20) NOT NULL
        ');

        // Ubah ID campaign menjadi VARCHAR dan hilangkan AUTO_INCREMENT.
        DB::statement('
            ALTER TABLE campaigns
            MODIFY id_campaign VARCHAR(20) NOT NULL
        ');

        // Sesuaikan tipe ID pada tabel pivot.
        DB::statement('
            ALTER TABLE campaign_talent
            MODIFY id_campaign VARCHAR(20) NOT NULL,
            MODIFY id_talent VARCHAR(20) NOT NULL
        ');

        // Pasang kembali primary key tabel pivot.
        DB::statement('
            ALTER TABLE campaign_talent
            ADD PRIMARY KEY (id_campaign, id_talent)
        ');

        // Pasang kembali foreign key campaign.
        DB::statement('
            ALTER TABLE campaign_talent
            ADD CONSTRAINT campaign_talent_id_campaign_foreign
            FOREIGN KEY (id_campaign)
            REFERENCES campaigns (id_campaign)
            ON DELETE CASCADE
        ');

        // Pasang kembali foreign key talent.
        DB::statement('
            ALTER TABLE campaign_talent
            ADD CONSTRAINT campaign_talent_id_talent_foreign
            FOREIGN KEY (id_talent)
            REFERENCES talents (id_talent)
            ON DELETE CASCADE
        ');
    }

    public function down(): void
    {
        // Tidak membalik perubahan ID agar data string tidak rusak.
    }
};
