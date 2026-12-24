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
 * Radius列表
 *
 * @method string getName() 获取<p>名称</p>
 * @method void setName(string $Name) 设置<p>名称</p>
 * @method string getIp() 获取<p>IP地址</p>
 * @method void setIp(string $Ip) 设置<p>IP地址</p>
 * @method integer getEmployeeAuthPort() 获取<p>员工认证端口</p>
 * @method void setEmployeeAuthPort(integer $EmployeeAuthPort) 设置<p>员工认证端口</p>
 * @method integer getEmployeeAccountingPort() 获取<p>员工计费端口</p>
 * @method void setEmployeeAccountingPort(integer $EmployeeAccountingPort) 设置<p>员工计费端口</p>
 * @method integer getGuestAuthPort() 获取<p>访客认证端口</p>
 * @method void setGuestAuthPort(integer $GuestAuthPort) 设置<p>访客认证端口</p>
 * @method integer getGuestAccountingPort() 获取<p>访客计费端口</p>
 * @method void setGuestAccountingPort(integer $GuestAccountingPort) 设置<p>访客计费端口</p>
 * @method integer getWiredAccountingPort() 获取<p>有线计费端口</p>
 * @method void setWiredAccountingPort(integer $WiredAccountingPort) 设置<p>有线计费端口</p>
 * @method integer getWiredAuthPort() 获取<p>有线认证端口</p>
 * @method void setWiredAuthPort(integer $WiredAuthPort) 设置<p>有线认证端口</p>
 */
class NetDevRadiusInfo extends AbstractModel
{
    /**
     * @var string <p>名称</p>
     */
    public $Name;

    /**
     * @var string <p>IP地址</p>
     */
    public $Ip;

    /**
     * @var integer <p>员工认证端口</p>
     */
    public $EmployeeAuthPort;

    /**
     * @var integer <p>员工计费端口</p>
     */
    public $EmployeeAccountingPort;

    /**
     * @var integer <p>访客认证端口</p>
     */
    public $GuestAuthPort;

    /**
     * @var integer <p>访客计费端口</p>
     */
    public $GuestAccountingPort;

    /**
     * @var integer <p>有线计费端口</p>
     */
    public $WiredAccountingPort;

    /**
     * @var integer <p>有线认证端口</p>
     */
    public $WiredAuthPort;

    /**
     * @param string $Name <p>名称</p>
     * @param string $Ip <p>IP地址</p>
     * @param integer $EmployeeAuthPort <p>员工认证端口</p>
     * @param integer $EmployeeAccountingPort <p>员工计费端口</p>
     * @param integer $GuestAuthPort <p>访客认证端口</p>
     * @param integer $GuestAccountingPort <p>访客计费端口</p>
     * @param integer $WiredAccountingPort <p>有线计费端口</p>
     * @param integer $WiredAuthPort <p>有线认证端口</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Ip",$param) and $param["Ip"] !== null) {
            $this->Ip = $param["Ip"];
        }

        if (array_key_exists("EmployeeAuthPort",$param) and $param["EmployeeAuthPort"] !== null) {
            $this->EmployeeAuthPort = $param["EmployeeAuthPort"];
        }

        if (array_key_exists("EmployeeAccountingPort",$param) and $param["EmployeeAccountingPort"] !== null) {
            $this->EmployeeAccountingPort = $param["EmployeeAccountingPort"];
        }

        if (array_key_exists("GuestAuthPort",$param) and $param["GuestAuthPort"] !== null) {
            $this->GuestAuthPort = $param["GuestAuthPort"];
        }

        if (array_key_exists("GuestAccountingPort",$param) and $param["GuestAccountingPort"] !== null) {
            $this->GuestAccountingPort = $param["GuestAccountingPort"];
        }

        if (array_key_exists("WiredAccountingPort",$param) and $param["WiredAccountingPort"] !== null) {
            $this->WiredAccountingPort = $param["WiredAccountingPort"];
        }

        if (array_key_exists("WiredAuthPort",$param) and $param["WiredAuthPort"] !== null) {
            $this->WiredAuthPort = $param["WiredAuthPort"];
        }
    }
}
