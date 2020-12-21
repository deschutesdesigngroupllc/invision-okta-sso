<?php

namespace IPS\okta\Integration;

interface Factory
{
    public function getProvider() : string;
    public function getClientId() : string;
    public function getClientSecret() : string;
    public function getScopes() : array;
    public function setVerifyHost() : bool;
    public function setVerifyPeer() : bool;
    public function getCertificate();
    public function getCertificatePath();
    public function getLogoutUrl();
    public function getRegistrationUrl();
}
