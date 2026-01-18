<?php

interface JXK_Action
{
    public function getTitle();
    public function addAction();
    public function getText();
    public function getTopic();
}

class JK_Action
{
    protected $title, $text, $topic;

    public function setTitle($text = '')
    {
        $this->title = $text;
    }

    public function getText()
    {
        return $this->text;
    }
    public function setTopic($text = '')
    {
        $this->topic = $text;
    }
    public function getTopic()
    {
        return $this->topic;
    }
    public function setText($text = '')
    {
        $this->text = $text;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function commingsoon()
    {
        echo "<h1>Action Comming Soon!</h1>";
    }

    public function reqlogin()
    {
        if (!isset($_SESSION['user_id'])) {

            return false;
        } else {
            return true;
        }
        return true;
    }
}
