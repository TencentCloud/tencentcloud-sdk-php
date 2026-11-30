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
 * 主机资产指纹-Web应用
 *
 * @method string getDesc() 获取<p>应用描述</p>
 * @method void setDesc(string $Desc) 设置<p>应用描述</p>
 * @method string getDomain() 获取<p>域名</p>
 * @method void setDomain(string $Domain) 设置<p>域名</p>
 * @method integer getFirstTime() 获取<p>首次采集时间（Unix时间戳）</p>
 * @method void setFirstTime(integer $FirstTime) 设置<p>首次采集时间（Unix时间戳）</p>
 * @method integer getIsNew() 获取<p>是否新增</p>
 * @method void setIsNew(integer $IsNew) 设置<p>是否新增</p>
 * @method MachineBaseInfo getMachineInfo() 获取<p>主机基本信息</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) 设置<p>主机基本信息</p>
 * @method string getName() 获取<p>名称</p>
 * @method void setName(string $Name) 设置<p>名称</p>
 * @method integer getPluginCount() 获取<p>插件数</p>
 * @method void setPluginCount(integer $PluginCount) 设置<p>插件数</p>
 * @method string getRootPath() 获取<p>根路径</p>
 * @method void setRootPath(string $RootPath) 设置<p>根路径</p>
 * @method string getServiceType() 获取<p>服务类型</p>
 * @method void setServiceType(string $ServiceType) 设置<p>服务类型</p>
 * @method integer getUpdateTime() 获取<p>数据更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>数据更新时间（Unix时间戳）</p>
 * @method string getVersion() 获取<p>版本</p>
 * @method void setVersion(string $Version) 设置<p>版本</p>
 * @method string getVirtualPath() 获取<p>虚拟路径</p>
 * @method void setVirtualPath(string $VirtualPath) 设置<p>虚拟路径</p>
 */
class MachineWebApp extends AbstractModel
{
    /**
     * @var string <p>应用描述</p>
     */
    public $Desc;

    /**
     * @var string <p>域名</p>
     */
    public $Domain;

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
     * @var string <p>名称</p>
     */
    public $Name;

    /**
     * @var integer <p>插件数</p>
     */
    public $PluginCount;

    /**
     * @var string <p>根路径</p>
     */
    public $RootPath;

    /**
     * @var string <p>服务类型</p>
     */
    public $ServiceType;

    /**
     * @var integer <p>数据更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>版本</p>
     */
    public $Version;

    /**
     * @var string <p>虚拟路径</p>
     */
    public $VirtualPath;

    /**
     * @param string $Desc <p>应用描述</p>
     * @param string $Domain <p>域名</p>
     * @param integer $FirstTime <p>首次采集时间（Unix时间戳）</p>
     * @param integer $IsNew <p>是否新增</p>
     * @param MachineBaseInfo $MachineInfo <p>主机基本信息</p>
     * @param string $Name <p>名称</p>
     * @param integer $PluginCount <p>插件数</p>
     * @param string $RootPath <p>根路径</p>
     * @param string $ServiceType <p>服务类型</p>
     * @param integer $UpdateTime <p>数据更新时间（Unix时间戳）</p>
     * @param string $Version <p>版本</p>
     * @param string $VirtualPath <p>虚拟路径</p>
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

        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("PluginCount",$param) and $param["PluginCount"] !== null) {
            $this->PluginCount = $param["PluginCount"];
        }

        if (array_key_exists("RootPath",$param) and $param["RootPath"] !== null) {
            $this->RootPath = $param["RootPath"];
        }

        if (array_key_exists("ServiceType",$param) and $param["ServiceType"] !== null) {
            $this->ServiceType = $param["ServiceType"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("VirtualPath",$param) and $param["VirtualPath"] !== null) {
            $this->VirtualPath = $param["VirtualPath"];
        }
    }
}
