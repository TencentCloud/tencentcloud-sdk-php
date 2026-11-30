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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 机器基本信息
 *
 * @method integer getAppId() 获取<p>账号AppId</p>
 * @method void setAppId(integer $AppId) 设置<p>账号AppId</p>
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method string getInstanceName() 获取<p>实例名称</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名称</p>
 * @method string getOsInfo() 获取<p>操作系统信息</p>
 * @method void setOsInfo(string $OsInfo) 设置<p>操作系统信息</p>
 * @method string getPrivateIP() 获取<p>内网IP</p>
 * @method void setPrivateIP(string $PrivateIP) 设置<p>内网IP</p>
 * @method string getQuuid() 获取<p>主机唯一标识</p>
 * @method void setQuuid(string $Quuid) 设置<p>主机唯一标识</p>
 * @method string getWanIp() 获取<p>外网IP</p>
 * @method void setWanIp(string $WanIp) 设置<p>外网IP</p>
 */
class MachineBaseInfo extends AbstractModel
{
    /**
     * @var integer <p>账号AppId</p>
     */
    public $AppId;

    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>实例名称</p>
     */
    public $InstanceName;

    /**
     * @var string <p>操作系统信息</p>
     */
    public $OsInfo;

    /**
     * @var string <p>内网IP</p>
     */
    public $PrivateIP;

    /**
     * @var string <p>主机唯一标识</p>
     */
    public $Quuid;

    /**
     * @var string <p>外网IP</p>
     */
    public $WanIp;

    /**
     * @param integer $AppId <p>账号AppId</p>
     * @param string $InstanceId <p>实例ID</p>
     * @param string $InstanceName <p>实例名称</p>
     * @param string $OsInfo <p>操作系统信息</p>
     * @param string $PrivateIP <p>内网IP</p>
     * @param string $Quuid <p>主机唯一标识</p>
     * @param string $WanIp <p>外网IP</p>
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("OsInfo",$param) and $param["OsInfo"] !== null) {
            $this->OsInfo = $param["OsInfo"];
        }

        if (array_key_exists("PrivateIP",$param) and $param["PrivateIP"] !== null) {
            $this->PrivateIP = $param["PrivateIP"];
        }

        if (array_key_exists("Quuid",$param) and $param["Quuid"] !== null) {
            $this->Quuid = $param["Quuid"];
        }

        if (array_key_exists("WanIp",$param) and $param["WanIp"] !== null) {
            $this->WanIp = $param["WanIp"];
        }
    }
}
