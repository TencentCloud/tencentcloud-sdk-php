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
 * 主机资产指纹-启动服务
 *
 * @method integer getFirstTime() 获取<p>首次采集时间（Unix时间戳）</p>
 * @method void setFirstTime(integer $FirstTime) 设置<p>首次采集时间（Unix时间戳）</p>
 * @method integer getIsAutoRun() 获取<p>是否开机自启</p>
 * @method void setIsAutoRun(integer $IsAutoRun) 设置<p>是否开机自启</p>
 * @method integer getIsNew() 获取<p>是否新增</p>
 * @method void setIsNew(integer $IsNew) 设置<p>是否新增</p>
 * @method MachineBaseInfo getMachineInfo() 获取<p>主机基本信息</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) 设置<p>主机基本信息</p>
 * @method string getName() 获取<p>名称</p>
 * @method void setName(string $Name) 设置<p>名称</p>
 * @method string getPath() 获取<p>路径</p>
 * @method void setPath(string $Path) 设置<p>路径</p>
 * @method string getStatus() 获取<p>状态</p>
 * @method void setStatus(string $Status) 设置<p>状态</p>
 * @method string getType() 获取<p>类型</p>
 * @method void setType(string $Type) 设置<p>类型</p>
 * @method integer getUpdateTime() 获取<p>数据更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>数据更新时间（Unix时间戳）</p>
 * @method string getUser() 获取<p>用户</p>
 * @method void setUser(string $User) 设置<p>用户</p>
 */
class MachineInitService extends AbstractModel
{
    /**
     * @var integer <p>首次采集时间（Unix时间戳）</p>
     */
    public $FirstTime;

    /**
     * @var integer <p>是否开机自启</p>
     */
    public $IsAutoRun;

    /**
     * @var integer <p>是否新增</p>
     */
    public $IsNew;

    /**
     * @var MachineBaseInfo <p>主机基本信息</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>名称</p>
     */
    public $Name;

    /**
     * @var string <p>路径</p>
     */
    public $Path;

    /**
     * @var string <p>状态</p>
     */
    public $Status;

    /**
     * @var string <p>类型</p>
     */
    public $Type;

    /**
     * @var integer <p>数据更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>用户</p>
     */
    public $User;

    /**
     * @param integer $FirstTime <p>首次采集时间（Unix时间戳）</p>
     * @param integer $IsAutoRun <p>是否开机自启</p>
     * @param integer $IsNew <p>是否新增</p>
     * @param MachineBaseInfo $MachineInfo <p>主机基本信息</p>
     * @param string $Name <p>名称</p>
     * @param string $Path <p>路径</p>
     * @param string $Status <p>状态</p>
     * @param string $Type <p>类型</p>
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
        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("IsAutoRun",$param) and $param["IsAutoRun"] !== null) {
            $this->IsAutoRun = $param["IsAutoRun"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }
    }
}
