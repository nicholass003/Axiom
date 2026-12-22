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
