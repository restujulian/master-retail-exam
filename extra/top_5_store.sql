SELECT 
    store_code, SUM(amount) AS total_omzet
FROM 
    sales_transaction
GROUP BY store_code
ORDER BY total_omzet DESC
LIMIT 5