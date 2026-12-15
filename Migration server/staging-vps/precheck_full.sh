#!/bin/bash
# Full pre-check output saved to file
bash /root/migration/check_columns.sh /root/migration/csv_src > /root/migration/precheck_full.txt 2>&1
echo "issue lines: $(grep -cE 'MISSING-IN-DB|TABLE-MISSING' /root/migration/precheck_full.txt)"
grep -E 'MISSING-IN-DB|TABLE-MISSING|TOTAL ISSUES' /root/migration/precheck_full.txt | cut -c1-400
echo "FULL_LIST_SAVED"