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
 * 主机资产指纹-内核模块
 *
 * @method string getDesc() 获取<p>描述</p>
 * @method void setDesc(string $Desc) 设置<p>描述</p>
 * @method integer getFirstTime() 获取<p>首次采集时间（Unix时间戳）</p>
 * @method void setFirstTime(integer $FirstTime) 设置<p>首次采集时间（Unix时间戳）</p>
 * @method string getId() 获取<p>内核模块ID</p>
 * @method void setId(string $Id) 设置<p>内核模块ID</p>
 * @method integer getIsNew() 获取<p>是否新增</p>
 * @method void setIsNew(integer $IsNew) 设置<p>是否新增</p>
 * @method MachineBaseInfo getMachineInfo() 获取<p>主机基本信息</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) 设置<p>主机基本信息</p>
 * @method integer getModuleCount() 获取<p>依赖模块数</p>
 * @method void setModuleCount(integer $ModuleCount) 设置<p>依赖模块数</p>
 * @method string getName() 获取<p>名称</p>
 * @method void setName(string $Name) 设置<p>名称</p>
 * @method string getPath() 获取<p>路径</p>
 * @method void setPath(string $Path) 设置<p>路径</p>
 * @method integer getProcessCount() 获取<p>被依赖进程数</p>
 * @method void setProcessCount(integer $ProcessCount) 设置<p>被依赖进程数</p>
 * @method integer getSize() 获取<p>大小</p>
 * @method void setSize(integer $Size) 设置<p>大小</p>
 * @method integer getUpdateTime() 获取<p>数据更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>数据更新时间（Unix时间戳）</p>
 * @method string getVersion() 获取<p>版本</p>
 * @method void setVersion(string $Version) 设置<p>版本</p>
 */
class MachineCoreModule extends AbstractModel
{
    /**
     * @var string <p>描述</p>
     */
    public $Desc;

    /**
     * @var integer <p>首次采集时间（Unix时间戳）</p>
     */
    public $FirstTime;

    /**
     * @var string <p>内核模块ID</p>
     */
    public $Id;

    /**
     * @var integer <p>是否新增</p>
     */
    public $IsNew;

    /**
     * @var MachineBaseInfo <p>主机基本信息</p>
     */
    public $MachineInfo;

    /**
     * @var integer <p>依赖模块数</p>
     */
    public $ModuleCount;

    /**
     * @var string <p>名称</p>
     */
    public $Name;

    /**
     * @var string <p>路径</p>
     */
    public $Path;

    /**
     * @var integer <p>被依赖进程数</p>
     */
    public $ProcessCount;

    /**
     * @var integer <p>大小</p>
     */
    public $Size;

    /**
     * @var integer <p>数据更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>版本</p>
     */
    public $Version;

    /**
     * @param string $Desc <p>描述</p>
     * @param integer $FirstTime <p>首次采集时间（Unix时间戳）</p>
     * @param string $Id <p>内核模块ID</p>
     * @param integer $IsNew <p>是否新增</p>
     * @param MachineBaseInfo $MachineInfo <p>主机基本信息</p>
     * @param integer $ModuleCount <p>依赖模块数</p>
     * @param string $Name <p>名称</p>
     * @param string $Path <p>路径</p>
     * @param integer $ProcessCount <p>被依赖进程数</p>
     * @param integer $Size <p>大小</p>
     * @param integer $UpdateTime <p>数据更新时间（Unix时间戳）</p>
     * @param string $Version <p>版本</p>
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
        if (array_key_exists("Desc",$param) and $param["Desc"] !== null) {
            $this->Desc = $param["Desc"];
        }

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("ModuleCount",$param) and $param["ModuleCount"] !== null) {
            $this->ModuleCount = $param["ModuleCount"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("ProcessCount",$param) and $param["ProcessCount"] !== null) {
            $this->ProcessCount = $param["ProcessCount"];
        }

        if (array_key_exists("Size",$param) and $param["Size"] !== null) {
            $this->Size = $param["Size"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }
    }
}
