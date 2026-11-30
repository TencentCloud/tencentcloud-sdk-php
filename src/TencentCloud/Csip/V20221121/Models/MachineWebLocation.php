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
 * 主机资产指纹-Web站点
 *
 * @method string getCommand() 获取<p>启动命令</p>
 * @method void setCommand(string $Command) 设置<p>启动命令</p>
 * @method integer getFirstTime() 获取<p>首次采集时间（Unix时间戳）</p>
 * @method void setFirstTime(integer $FirstTime) 设置<p>首次采集时间（Unix时间戳）</p>
 * @method string getIp() 获取<p>绑定IP</p>
 * @method void setIp(string $Ip) 设置<p>绑定IP</p>
 * @method integer getIsNew() 获取<p>是否新增</p>
 * @method void setIsNew(integer $IsNew) 设置<p>是否新增</p>
 * @method MachineBaseInfo getMachineInfo() 获取<p>主机基本信息</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) 设置<p>主机基本信息</p>
 * @method string getMainPath() 获取<p>主目录</p>
 * @method void setMainPath(string $MainPath) 设置<p>主目录</p>
 * @method string getMainPathOwner() 获取<p>主目录所有者</p>
 * @method void setMainPathOwner(string $MainPathOwner) 设置<p>主目录所有者</p>
 * @method string getName() 获取<p>域名</p>
 * @method void setName(string $Name) 设置<p>域名</p>
 * @method integer getPathCount() 获取<p>路径数</p>
 * @method void setPathCount(integer $PathCount) 设置<p>路径数</p>
 * @method string getPermission() 获取<p>拥有者权限</p>
 * @method void setPermission(string $Permission) 设置<p>拥有者权限</p>
 * @method string getPort() 获取<p>端口</p>
 * @method void setPort(string $Port) 设置<p>端口</p>
 * @method string getProto() 获取<p>协议</p>
 * @method void setProto(string $Proto) 设置<p>协议</p>
 * @method integer getSafeStatus() 获取<p>安全模块状态，取值：0-未启用，1-启用，999-空（仅nginx）</p>
 * @method void setSafeStatus(integer $SafeStatus) 设置<p>安全模块状态，取值：0-未启用，1-启用，999-空（仅nginx）</p>
 * @method string getServiceType() 获取<p>服务类型</p>
 * @method void setServiceType(string $ServiceType) 设置<p>服务类型</p>
 * @method integer getUpdateTime() 获取<p>数据更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>数据更新时间（Unix时间戳）</p>
 * @method string getUser() 获取<p>运行用户</p>
 * @method void setUser(string $User) 设置<p>运行用户</p>
 * @method string getWebId() 获取<p>Web站点ID</p>
 * @method void setWebId(string $WebId) 设置<p>Web站点ID</p>
 */
class MachineWebLocation extends AbstractModel
{
    /**
     * @var string <p>启动命令</p>
     */
    public $Command;

    /**
     * @var integer <p>首次采集时间（Unix时间戳）</p>
     */
    public $FirstTime;

    /**
     * @var string <p>绑定IP</p>
     */
    public $Ip;

    /**
     * @var integer <p>是否新增</p>
     */
    public $IsNew;

    /**
     * @var MachineBaseInfo <p>主机基本信息</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>主目录</p>
     */
    public $MainPath;

    /**
     * @var string <p>主目录所有者</p>
     */
    public $MainPathOwner;

    /**
     * @var string <p>域名</p>
     */
    public $Name;

    /**
     * @var integer <p>路径数</p>
     */
    public $PathCount;

    /**
     * @var string <p>拥有者权限</p>
     */
    public $Permission;

    /**
     * @var string <p>端口</p>
     */
    public $Port;

    /**
     * @var string <p>协议</p>
     */
    public $Proto;

    /**
     * @var integer <p>安全模块状态，取值：0-未启用，1-启用，999-空（仅nginx）</p>
     */
    public $SafeStatus;

    /**
     * @var string <p>服务类型</p>
     */
    public $ServiceType;

    /**
     * @var integer <p>数据更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>运行用户</p>
     */
    public $User;

    /**
     * @var string <p>Web站点ID</p>
     */
    public $WebId;

    /**
     * @param string $Command <p>启动命令</p>
     * @param integer $FirstTime <p>首次采集时间（Unix时间戳）</p>
     * @param string $Ip <p>绑定IP</p>
     * @param integer $IsNew <p>是否新增</p>
     * @param MachineBaseInfo $MachineInfo <p>主机基本信息</p>
     * @param string $MainPath <p>主目录</p>
     * @param string $MainPathOwner <p>主目录所有者</p>
     * @param string $Name <p>域名</p>
     * @param integer $PathCount <p>路径数</p>
     * @param string $Permission <p>拥有者权限</p>
     * @param string $Port <p>端口</p>
     * @param string $Proto <p>协议</p>
     * @param integer $SafeStatus <p>安全模块状态，取值：0-未启用，1-启用，999-空（仅nginx）</p>
     * @param string $ServiceType <p>服务类型</p>
     * @param integer $UpdateTime <p>数据更新时间（Unix时间戳）</p>
     * @param string $User <p>运行用户</p>
     * @param string $WebId <p>Web站点ID</p>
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

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("Ip",$param) and $param["Ip"] !== null) {
            $this->Ip = $param["Ip"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("MainPath",$param) and $param["MainPath"] !== null) {
            $this->MainPath = $param["MainPath"];
        }

        if (array_key_exists("MainPathOwner",$param) and $param["MainPathOwner"] !== null) {
            $this->MainPathOwner = $param["MainPathOwner"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("PathCount",$param) and $param["PathCount"] !== null) {
            $this->PathCount = $param["PathCount"];
        }

        if (array_key_exists("Permission",$param) and $param["Permission"] !== null) {
            $this->Permission = $param["Permission"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Proto",$param) and $param["Proto"] !== null) {
            $this->Proto = $param["Proto"];
        }

        if (array_key_exists("SafeStatus",$param) and $param["SafeStatus"] !== null) {
            $this->SafeStatus = $param["SafeStatus"];
        }

        if (array_key_exists("ServiceType",$param) and $param["ServiceType"] !== null) {
            $this->ServiceType = $param["ServiceType"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("WebId",$param) and $param["WebId"] !== null) {
            $this->WebId = $param["WebId"];
        }
    }
}
