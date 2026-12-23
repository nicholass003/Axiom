# ⚡ Axiom

A protocol translation library for Minecraft Bedrock Edition.

Lightweight, extensible, and designed for multi-version support.

---

## ✨ Features

* Multi-version Bedrock protocol support
* Clean codec-based architecture
* Lightweight and extensible design
* Strict typing with modern PHP
* Protocol inheritance system
* Virion-compatible for PocketMine-MP

---

## 📋 Supported Protocols

| Protocol | Minecraft Version |
| -------- | ----------------- |
| 2272     | 1.27.0            |
| 2259     | 1.26.70           |
| 2225     | 1.26.60           |
| 2193     | 1.26.50           |
| 2168     | 1.26.40           |
| 1001     | 1.26.30           |
| 975      | 1.26.20           |
| 944      | 1.26.10           |
| 924      | 1.26.0            |
| 898      | 1.21.130          |
| 860      | 1.21.124          |
| 859      | 1.21.120          |
| 844      | 1.21.111          |
| 827      | 1.21.100          |
| 819      | 1.21.93           |
| 818      | 1.21.90           |
| 800      | 1.21.80           |
| 786      | 1.21.70           |
| 776      | 1.21.60           |
| 766      | 1.21.50           |
| 748      | 1.21.40           |
| 729      | 1.21.30           |
| 712      | 1.21.20           |
| 686      | 1.21.2            |
| 685      | 1.21.0            |
| 671      | 1.20.80           |
| 662      | 1.20.70           |
| 649      | 1.20.60           |
| 630      | 1.20.50           |
| 622      | 1.20.40           |
| 618      | 1.20.30           |
| 594      | 1.20.10           |
| 589      | 1.20.0            |
| 582      | 1.19.80           |
| 575      | 1.19.70           |
| 568      | 1.19.63           |
| 567      | 1.19.60           |
| 560      | 1.19.50           |
| 557      | 1.19.40           |
| 554      | 1.19.30           |
| 545      | 1.19.21           |
| 544      | 1.19.20           |
| 534      | 1.19.10           |
| 527      | 1.19.0            |
| 503      | 1.18.30           |
| 486      | 1.18.10           |
| 475      | 1.18.0            |
| 471      | 1.17.40           |
| 465      | 1.17.30           |
| 448      | 1.17.10           |
| 440      | 1.17.0            |
| 431      | 1.16.220          |
| 428      | 1.16.210          |
| 422      | 1.16.200          |
| 419      | 1.16.100          |
| 408      | 1.16.20           |
| 407      | 1.16.0            |
| 390      | 1.14.60           |
| 389      | 1.14.0            |
| 388      | 1.13.0            |
| 361      | 1.12.0            |
| 354      | 1.11.0            |
| 340      | 1.10.0            |
| 332      | 1.9.0             |
| 313      | 1.8.0             |
| 291      | 1.7.0             |
| 45       | 0.14.0.7          |
| 41       | 0.14.0.1          |

---

## 📦 Installation

```bash
composer require nicholass003/axiom
```

---

## 🚀 Basic Usage

```php
use Nicholass003\Axiom\Axiom;

$builder = Axiom::for(898);
```

```php
$codec = $builder->get($packetId);
$packet = $codec->decode($reader, $builder->getCodecType());
```

---
