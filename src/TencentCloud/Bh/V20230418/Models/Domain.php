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
namespace TencentCloud\Bh\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 网络域
 *
 * @method integer getId() 获取<p>自增id</p>
 * @method void setId(integer $Id) 设置<p>自增id</p>
 * @method string getDomainId() 获取<p>网络域id</p>
 * @method void setDomainId(string $DomainId) 设置<p>网络域id</p>
 * @method string getDomainName() 获取<p>网络域名称</p>
 * @method void setDomainName(string $DomainName) 设置<p>网络域名称</p>
 * @method string getResourceId() 获取<p>堡垒机id</p>
 * @method void setResourceId(string $ResourceId) 设置<p>堡垒机id</p>
 * @method array getWhiteIpSet() 获取<p>ip或网段</p><p>参数格式：ip：192.168.0.1；网段 192.168.0.0/24</p>
 * @method void setWhiteIpSet(array $WhiteIpSet) 设置<p>ip或网段</p><p>参数格式：ip：192.168.0.1；网段 192.168.0.0/24</p>
 * @method integer getEnabled() 获取<p>是否启用  默认 1启用 0禁用</p>
 * @method void setEnabled(integer $Enabled) 设置<p>是否启用  默认 1启用 0禁用</p>
 * @method integer getStatus() 获取<p>状态 0-已断开  1-已连接</p>
 * @method void setStatus(integer $Status) 设置<p>状态 0-已断开  1-已连接</p>
 * @method string getCreateTime() 获取<p>网络域创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>网络域创建时间</p>
 * @method integer getDefault() 获取<p>是否资源默认网络域 1-资源默认网络域 0-用户添加网络域</p>
 * @method void setDefault(integer $Default) 设置<p>是否资源默认网络域 1-资源默认网络域 0-用户添加网络域</p>
 */
class Domain extends AbstractModel
{
    /**
     * @var integer <p>自增id</p>
     */
    public $Id;

    /**
     * @var string <p>网络域id</p>
     */
    public $DomainId;

    /**
     * @var string <p>网络域名称</p>
     */
    public $DomainName;

    /**
     * @var string <p>堡垒机id</p>
     */
    public $ResourceId;

    /**
     * @var array <p>ip或网段</p><p>参数格式：ip：192.168.0.1；网段 192.168.0.0/24</p>
     */
    public $WhiteIpSet;

    /**
     * @var integer <p>是否启用  默认 1启用 0禁用</p>
     */
    public $Enabled;

    /**
     * @var integer <p>状态 0-已断开  1-已连接</p>
     */
    public $Status;

    /**
     * @var string <p>网络域创建时间</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>是否资源默认网络域 1-资源默认网络域 0-用户添加网络域</p>
     */
    public $Default;

    /**
     * @param integer $Id <p>自增id</p>
     * @param string $DomainId <p>网络域id</p>
     * @param string $DomainName <p>网络域名称</p>
     * @param string $ResourceId <p>堡垒机id</p>
     * @param array $WhiteIpSet <p>ip或网段</p><p>参数格式：ip：192.168.0.1；网段 192.168.0.0/24</p>
     * @param integer $Enabled <p>是否启用  默认 1启用 0禁用</p>
     * @param integer $Status <p>状态 0-已断开  1-已连接</p>
     * @param string $CreateTime <p>网络域创建时间</p>
     * @param integer $Default <p>是否资源默认网络域 1-资源默认网络域 0-用户添加网络域</p>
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

        if (array_key_exists("DomainId",$param) and $param["DomainId"] !== null) {
            $this->DomainId = $param["DomainId"];
        }

        if (array_key_exists("DomainName",$param) and $param["DomainName"] !== null) {
            $this->DomainName = $param["DomainName"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("WhiteIpSet",$param) and $param["WhiteIpSet"] !== null) {
            $this->WhiteIpSet = $param["WhiteIpSet"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Default",$param) and $param["Default"] !== null) {
            $this->Default = $param["Default"];
        }
    }
}
