<?php

namespace App\Entity;

use App\Repository\TaskRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=TaskRepository::class)
 */
class Task
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\ManyToOne(targetEntity=Project::class, inversedBy="tasks")
     * @ORM\JoinColumn(nullable=false)
     */
    private $id_project;

    // /**
    //  * @ORM\ManyToOne(targetEntity=Users::class, inversedBy="tasks")
    //  * @ORM\JoinColumn(nullable=false)
    //  */
    // private $id_user;

    // /**
    //  * @ORM\Column(type="integer")
    //  */
    // private $rate;

    /**
     * @ORM\Column(type="text")
     */
    private $description;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdProject(): ?Project
    {
        return $this->id_project;
    }

    public function setIdProject(?Project $id_project): self
    {
        $this->id_project = $id_project;

        return $this;
    }

    // public function getIdUser(): ?users
    // {
    //     return $this->id_user;
    // }

    // public function setIdUser(?users $id_user): self
    // {
    //     $this->id_user = $id_user;

    //     return $this;
    // }

    // public function getRate(): ?int
    // {
    //     return $this->rate;
    // }

    // public function setRate(int $rate): self
    // {
    //     $this->rate = $rate;

    //     return $this;
    // }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }
}
