# Σχεδιασμός Τοπολογίας Cisco Packet Tracer

Αυτή η τοπολογία υποστηρίζει την εφαρμογή παρακολούθησης ενεργειακής κατανάλωσης και καλύπτει τις απαιτήσεις του ΜΕΡΟΥΣ Β.

## Απαιτήσεις Τοπολογίας
- 5 routers
- 2 switches
- 2 τερματικές συσκευές (PCs)
- Τα PCs βρίσκονται σε διαφορετικά δίκτυα
- Κυκλική τοπολογία
- Δυναμική δρομολόγηση (RIP ή OSPF)
- Επιβεβαίωση HTTP πρόσβασης στο website από ένα PC

## Στοιχεία Τοπολογίας

### Συσκευές
- Router0
- Router1
- Router2
- Router3
- Router4
- Switch0
- Switch1
- PC0
- PC1

### Δίκτυα και IP
- Διασύνδεση Router0-Router1: 10.0.0.0/30
- Διασύνδεση Router1-Router2: 10.0.0.4/30
- Διασύνδεση Router2-Router3: 10.0.0.8/30
- Διασύνδεση Router3-Router4: 10.0.0.12/30
- Διασύνδεση Router4-Router0: 10.0.0.16/30
- Router0 προς Switch0: 192.168.10.0/24
- Router3 προς Switch1: 192.168.20.0/24

### PC IP Διευθύνσεις
- PC0: 192.168.10.10 /24, Gateway 192.168.10.1
- PC1: 192.168.20.10 /24, Gateway 192.168.20.1

### Router Interfaces
- Router0:
  - G0/0: 192.168.10.1 /24
  - G0/1: 10.0.0.1 /30
  - G0/2: 10.0.0.17 /30
- Router1:
  - G0/0: 10.0.0.2 /30
  - G0/1: 10.0.0.5 /30
- Router2:
  - G0/0: 10.0.0.6 /30
  - G0/1: 10.0.0.9 /30
- Router3:
  - G0/0: 10.0.0.10 /30
  - G0/1: 192.168.20.1 /24
- Router4:
  - G0/0: 10.0.0.13 /30
  - G0/1: 10.0.0.18 /30

## Προτεινόμενη Διαμόρφωση Δρομολόγησης

### RIP
Σε κάθε router:
```
enable
configure terminal
router rip
version 2
network 10.0.0.0
network 192.168.10.0
network 192.168.20.0
no auto-summary
end
```

### OSPF (εναλλακτικά)
Σε κάθε router:
```
enable
configure terminal
router ospf 1
network 10.0.0.0 0.0.0.3 area 0
network 10.0.0.4 0.0.0.3 area 0
network 10.0.0.8 0.0.0.3 area 0
network 10.0.0.12 0.0.0.3 area 0
network 10.0.0.16 0.0.0.1 area 0
network 192.168.10.0 0.0.0.255 area 0
network 192.168.20.0 0.0.0.255 area 0
end
```

## Έλεγχος Συνδεσιμότητας
1. Από PC0: `ping 192.168.20.10`
2. Από PC0: `ping 10.0.0.18`
3. Από PC1: `ping 192.168.10.10`
4. Από PC0: `ping 192.168.10.1`

## HTTP Πρόσβαση στο Website
- Εγκαταστήστε το XAMPP και αντιγράψτε τον φάκελο `projectsiteNo2` στο `htdocs`.
- Στον browser του PC0 ή PC1, επισκεφθείτε `http://<IP του web server>/<project folder>/index.php`.
- Αν ο web server τρέχει στο PC0, χρησιμοποιήστε `http://192.168.10.10/projectsiteNo2/index.php`.

## Επιπλέον Σημειώσεις
- Το δίκτυο είναι κυκλικό χάρη στη σύνδεση Router4 -> Router0.
- Οι δύο PCs βρίσκονται σε διαφορετικά δίκτυα και στην περιφέρεια της τοπολογίας.
- Η εφαρμoγή HTTP μπορεί να είναι προσβάσιμη μέσω router-to-router routing.
