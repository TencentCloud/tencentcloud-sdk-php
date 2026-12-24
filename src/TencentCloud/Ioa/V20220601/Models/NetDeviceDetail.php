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
namespace TencentCloud\Ioa\V20220601\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 网络设备列表
 *
 * @method integer getId() 获取<p>设备ID</p>
 * @method void setId(integer $Id) 设置<p>设备ID</p>
 * @method string getName() 获取<p>设备名称</p>
 * @method void setName(string $Name) 设置<p>设备名称</p>
 * @method string getIp() 获取<p>IP地址</p>
 * @method void setIp(string $Ip) 设置<p>IP地址</p>
 * @method string getMac() 获取<p>MAC地址</p>
 * @method void setMac(string $Mac) 设置<p>MAC地址</p>
 * @method integer getCoAPort() 获取<p>CoA端口</p>
 * @method void setCoAPort(integer $CoAPort) 设置<p>CoA端口</p>
 * @method array getUseType() 获取<p>开启能力类型（1:访客wifi, 2:员工wifi, 3:有线）</p>
 * @method void setUseType(array $UseType) 设置<p>开启能力类型（1:访客wifi, 2:员工wifi, 3:有线）</p>
 * @method string getSecret() 获取<p>共享密钥</p>
 * @method void setSecret(string $Secret) 设置<p>共享密钥</p>
 * @method string getAuthAddress() 获取<p>认证地址</p>
 * @method void setAuthAddress(string $AuthAddress) 设置<p>认证地址</p>
 * @method string getUsernameField() 获取<p>用户名字段</p>
 * @method void setUsernameField(string $UsernameField) 设置<p>用户名字段</p>
 * @method string getPasswordField() 获取<p>密码字段</p>
 * @method void setPasswordField(string $PasswordField) 设置<p>密码字段</p>
 * @method string getBrand() 获取<p>品牌</p>
 * @method void setBrand(string $Brand) 设置<p>品牌</p>
 * @method string getCustomField() 获取<p>自定义字段</p>
 * @method void setCustomField(string $CustomField) 设置<p>自定义字段</p>
 */
class NetDeviceDetail extends AbstractModel
{
    /**
     * @var integer <p>设备ID</p>
     */
    public $Id;

    /**
     * @var string <p>设备名称</p>
     */
    public $Name;

    /**
     * @var string <p>IP地址</p>
     */
    public $Ip;

    /**
     * @var string <p>MAC地址</p>
     */
    public $Mac;

    /**
     * @var integer <p>CoA端口</p>
     */
    public $CoAPort;

    /**
     * @var array <p>开启能力类型（1:访客wifi, 2:员工wifi, 3:有线）</p>
     */
    public $UseType;

    /**
     * @var string <p>共享密钥</p>
     */
    public $Secret;

    /**
     * @var string <p>认证地址</p>
     */
    public $AuthAddress;

    /**
     * @var string <p>用户名字段</p>
     */
    public $UsernameField;

    /**
     * @var string <p>密码字段</p>
     */
    public $PasswordField;

    /**
     * @var string <p>品牌</p>
     */
    public $Brand;

    /**
     * @var string <p>自定义字段</p>
     */
    public $CustomField;

    /**
     * @param integer $Id <p>设备ID</p>
     * @param string $Name <p>设备名称</p>
     * @param string $Ip <p>IP地址</p>
     * @param string $Mac <p>MAC地址</p>
     * @param integer $CoAPort <p>CoA端口</p>
     * @param array $UseType <p>开启能力类型（1:访客wifi, 2:员工wifi, 3:有线）</p>
     * @param string $Secret <p>共享密钥</p>
     * @param string $AuthAddress <p>认证地址</p>
     * @param string $UsernameField <p>用户名字段</p>
     * @param string $PasswordField <p>密码字段</p>
     * @param string $Brand <p>品牌</p>
     * @param string $CustomField <p>自定义字段</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Ip",$param) and $param["Ip"] !== null) {
            $this->Ip = $param["Ip"];
        }

        if (array_key_exists("Mac",$param) and $param["Mac"] !== null) {
            $this->Mac = $param["Mac"];
        }

        if (array_key_exists("CoAPort",$param) and $param["CoAPort"] !== null) {
            $this->CoAPort = $param["CoAPort"];
        }

        if (array_key_exists("UseType",$param) and $param["UseType"] !== null) {
            $this->UseType = $param["UseType"];
        }

        if (array_key_exists("Secret",$param) and $param["Secret"] !== null) {
            $this->Secret = $param["Secret"];
        }

        if (array_key_exists("AuthAddress",$param) and $param["AuthAddress"] !== null) {
            $this->AuthAddress = $param["AuthAddress"];
        }

        if (array_key_exists("UsernameField",$param) and $param["UsernameField"] !== null) {
            $this->UsernameField = $param["UsernameField"];
        }

        if (array_key_exists("PasswordField",$param) and $param["PasswordField"] !== null) {
            $this->PasswordField = $param["PasswordField"];
        }

        if (array_key_exists("Brand",$param) and $param["Brand"] !== null) {
            $this->Brand = $param["Brand"];
        }

        if (array_key_exists("CustomField",$param) and $param["CustomField"] !== null) {
            $this->CustomField = $param["CustomField"];
        }
    }
}
