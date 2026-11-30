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
 * 主机资产指纹-计划任务
 *
 * @method string getCommand() 获取<p>命令</p>
 * @method void setCommand(string $Command) 设置<p>命令</p>
 * @method string getConfigPath() 获取<p>配置路径</p>
 * @method void setConfigPath(string $ConfigPath) 设置<p>配置路径</p>
 * @method string getCycle() 获取<p>执行周期</p>
 * @method void setCycle(string $Cycle) 设置<p>执行周期</p>
 * @method integer getFirstTime() 获取<p>首次采集时间（Unix时间戳）</p>
 * @method void setFirstTime(integer $FirstTime) 设置<p>首次采集时间（Unix时间戳）</p>
 * @method integer getIsNew() 获取<p>是否新增</p>
 * @method void setIsNew(integer $IsNew) 设置<p>是否新增</p>
 * @method MachineBaseInfo getMachineInfo() 获取<p>主机基本信息</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) 设置<p>主机基本信息</p>
 * @method string getStatus() 获取<p>启用状态，取值：0-未启用，1-启用</p>
 * @method void setStatus(string $Status) 设置<p>启用状态，取值：0-未启用，1-启用</p>
 * @method integer getUpdateTime() 获取<p>数据更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>数据更新时间（Unix时间戳）</p>
 * @method string getUser() 获取<p>用户</p>
 * @method void setUser(string $User) 设置<p>用户</p>
 */
class MachinePlanTask extends AbstractModel
{
    /**
     * @var string <p>命令</p>
     */
    public $Command;

    /**
     * @var string <p>配置路径</p>
     */
    public $ConfigPath;

    /**
     * @var string <p>执行周期</p>
     */
    public $Cycle;

    /**
     * @var integer <p>首次采集时间（Unix时间戳）</p>
     */
    public $FirstTime;

    /**
     * @var integer <p>是否新增</p>
     */
    public $IsNew;

    /**
     * @var MachineBaseInfo <p>主机基本信息</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>启用状态，取值：0-未启用，1-启用</p>
     */
    public $Status;

    /**
     * @var integer <p>数据更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>用户</p>
     */
    public $User;

    /**
     * @param string $Command <p>命令</p>
     * @param string $ConfigPath <p>配置路径</p>
     * @param string $Cycle <p>执行周期</p>
     * @param integer $FirstTime <p>首次采集时间（Unix时间戳）</p>
     * @param integer $IsNew <p>是否新增</p>
     * @param MachineBaseInfo $MachineInfo <p>主机基本信息</p>
     * @param string $Status <p>启用状态，取值：0-未启用，1-启用</p>
     * @param integer $UpdateTime <p>数据更新时间（Unix时间戳）</p>
     * @param string $User <p>用户</p>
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
        if (array_key_exists("Command",$param) and $param["Command"] !== null) {
            $this->Command = $param["Command"];
        }

        if (array_key_exists("ConfigPath",$param) and $param["ConfigPath"] !== null) {
            $this->ConfigPath = $param["ConfigPath"];
        }

        if (array_key_exists("Cycle",$param) and $param["Cycle"] !== null) {
            $this->Cycle = $param["Cycle"];
        }

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }
    }
}
