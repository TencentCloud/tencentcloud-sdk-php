<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 外部KDC信息
 *
 * @method string getRealmName() 获取<p>realm域名</p>
 * @method void setRealmName(string $RealmName) 设置<p>realm域名</p>
 * @method array getKdcHosts() 获取<p>kdc地址</p>
 * @method void setKdcHosts(array $KdcHosts) 设置<p>kdc地址</p>
 * @method string getCredentialMode() 获取<p>凭据模式</p>
 * @method void setCredentialMode(string $CredentialMode) 设置<p>凭据模式</p>
 * @method array getKAdminHosts() 获取<p>KAdmin地址</p>
 * @method void setKAdminHosts(array $KAdminHosts) 设置<p>KAdmin地址</p>
 * @method string getKAdminPrincipal() 获取<p>KAdmin的principal</p>
 * @method void setKAdminPrincipal(string $KAdminPrincipal) 设置<p>KAdmin的principal</p>
 * @method string getKAdminPassword() 获取<p>KAdmin密码</p>
 * @method void setKAdminPassword(string $KAdminPassword) 设置<p>KAdmin密码</p>
 * @method array getServiceCredentials() 获取<p>凭据</p>
 * @method void setServiceCredentials(array $ServiceCredentials) 设置<p>凭据</p>
 * @method ExternalHdfsInfo getDependServicesHDFS() 获取<p>依赖HDFS服务</p>
 * @method void setDependServicesHDFS(ExternalHdfsInfo $DependServicesHDFS) 设置<p>依赖HDFS服务</p>
 * @method ExternalZkInfo getDependServicesZooKeeper() 获取<p>依赖zookeeper服务</p>
 * @method void setDependServicesZooKeeper(ExternalZkInfo $DependServicesZooKeeper) 设置<p>依赖zookeeper服务</p>
 */
class ExternalKdcInfo extends AbstractModel
{
    /**
     * @var string <p>realm域名</p>
     */
    public $RealmName;

    /**
     * @var array <p>kdc地址</p>
     */
    public $KdcHosts;

    /**
     * @var string <p>凭据模式</p>
     */
    public $CredentialMode;

    /**
     * @var array <p>KAdmin地址</p>
     */
    public $KAdminHosts;

    /**
     * @var string <p>KAdmin的principal</p>
     */
    public $KAdminPrincipal;

    /**
     * @var string <p>KAdmin密码</p>
     */
    public $KAdminPassword;

    /**
     * @var array <p>凭据</p>
     */
    public $ServiceCredentials;

    /**
     * @var ExternalHdfsInfo <p>依赖HDFS服务</p>
     */
    public $DependServicesHDFS;

    /**
     * @var ExternalZkInfo <p>依赖zookeeper服务</p>
     */
    public $DependServicesZooKeeper;

    /**
     * @param string $RealmName <p>realm域名</p>
     * @param array $KdcHosts <p>kdc地址</p>
     * @param string $CredentialMode <p>凭据模式</p>
     * @param array $KAdminHosts <p>KAdmin地址</p>
     * @param string $KAdminPrincipal <p>KAdmin的principal</p>
     * @param string $KAdminPassword <p>KAdmin密码</p>
     * @param array $ServiceCredentials <p>凭据</p>
     * @param ExternalHdfsInfo $DependServicesHDFS <p>依赖HDFS服务</p>
     * @param ExternalZkInfo $DependServicesZooKeeper <p>依赖zookeeper服务</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("RealmName",$param) and $param["RealmName"] !== null) {
            $this->RealmName = $param["RealmName"];
        }

        if (array_key_exists("KdcHosts",$param) and $param["KdcHosts"] !== null) {
            $this->KdcHosts = $param["KdcHosts"];
        }

        if (array_key_exists("CredentialMode",$param) and $param["CredentialMode"] !== null) {
            $this->CredentialMode = $param["CredentialMode"];
        }

        if (array_key_exists("KAdminHosts",$param) and $param["KAdminHosts"] !== null) {
            $this->KAdminHosts = $param["KAdminHosts"];
        }

        if (array_key_exists("KAdminPrincipal",$param) and $param["KAdminPrincipal"] !== null) {
            $this->KAdminPrincipal = $param["KAdminPrincipal"];
        }

        if (array_key_exists("KAdminPassword",$param) and $param["KAdminPassword"] !== null) {
            $this->KAdminPassword = $param["KAdminPassword"];
        }

        if (array_key_exists("ServiceCredentials",$param) and $param["ServiceCredentials"] !== null) {
            $this->ServiceCredentials = [];
            foreach ($param["ServiceCredentials"] as $key => $value){
                $obj = new ServiceCredential();
                $obj->deserialize($value);
                array_push($this->ServiceCredentials, $obj);
            }
        }

        if (array_key_exists("DependServicesHDFS",$param) and $param["DependServicesHDFS"] !== null) {
            $this->DependServicesHDFS = new ExternalHdfsInfo();
            $this->DependServicesHDFS->deserialize($param["DependServicesHDFS"]);
        }

        if (array_key_exists("DependServicesZooKeeper",$param) and $param["DependServicesZooKeeper"] !== null) {
            $this->DependServicesZooKeeper = new ExternalZkInfo();
            $this->DependServicesZooKeeper->deserialize($param["DependServicesZooKeeper"]);
        }
    }
}
