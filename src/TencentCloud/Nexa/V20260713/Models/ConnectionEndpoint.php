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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * <p>ConnectionEndpoint 单个连接端点，对应控制台连接信息中的一个条目。Address 为空表示还没有可用地址：Status=opening 时正在开通（此时也刻意不给地址），Status=closed 时未开启或引擎未启用</p>
 *
 * @method string getName() 获取<p>连接方式英文标识，如 MySQL、ArrowFlightSQL、LanceDB、IcebergREST、OpenSearch、SearchDashboard</p>
 * @method void setName(string $Name) 设置<p>连接方式英文标识，如 MySQL、ArrowFlightSQL、LanceDB、IcebergREST、OpenSearch、SearchDashboard</p>
 * @method string getTitle() 获取<p>连接方式标题（控制台条目名称），如 MySQL 协议、Arrow Flight SQL</p>
 * @method void setTitle(string $Title) 设置<p>连接方式标题（控制台条目名称），如 MySQL 协议、Arrow Flight SQL</p>
 * @method string getDescription() 获取<p>连接方式说明文案，描述该接入方式适用的场景</p>
 * @method void setDescription(string $Description) 设置<p>连接方式说明文案，描述该接入方式适用的场景</p>
 * @method string getAddress() 获取<p>连接地址，格式为 {VIP}:{端口}，如 10.0.15.25:3306。未开启（closed）或开启中（opening）时为空字符串</p>
 * @method void setAddress(string $Address) 设置<p>连接地址，格式为 {VIP}:{端口}，如 10.0.15.25:3306。未开启（closed）或开启中（opening）时为空字符串</p>
 * @method string getStatus() 获取<p>开通状态。取值：closed-未开启、opening-开启中（已提交开通，云巢尚未完成绑定）、opened-已开启</p>
 * @method void setStatus(string $Status) 设置<p>开通状态。取值：closed-未开启、opening-开启中（已提交开通，云巢尚未完成绑定）、opened-已开启</p>
 * @method string getStatusDesc() 获取<p>开通状态中文描述，与 Status 对应：未开启 / 开启中 / 已开启</p>
 * @method void setStatusDesc(string $StatusDesc) 设置<p>开通状态中文描述，与 Status 对应：未开启 / 开启中 / 已开启</p>
 */
class ConnectionEndpoint extends AbstractModel
{
    /**
     * @var string <p>连接方式英文标识，如 MySQL、ArrowFlightSQL、LanceDB、IcebergREST、OpenSearch、SearchDashboard</p>
     */
    public $Name;

    /**
     * @var string <p>连接方式标题（控制台条目名称），如 MySQL 协议、Arrow Flight SQL</p>
     */
    public $Title;

    /**
     * @var string <p>连接方式说明文案，描述该接入方式适用的场景</p>
     */
    public $Description;

    /**
     * @var string <p>连接地址，格式为 {VIP}:{端口}，如 10.0.15.25:3306。未开启（closed）或开启中（opening）时为空字符串</p>
     */
    public $Address;

    /**
     * @var string <p>开通状态。取值：closed-未开启、opening-开启中（已提交开通，云巢尚未完成绑定）、opened-已开启</p>
     */
    public $Status;

    /**
     * @var string <p>开通状态中文描述，与 Status 对应：未开启 / 开启中 / 已开启</p>
     */
    public $StatusDesc;

    /**
     * @param string $Name <p>连接方式英文标识，如 MySQL、ArrowFlightSQL、LanceDB、IcebergREST、OpenSearch、SearchDashboard</p>
     * @param string $Title <p>连接方式标题（控制台条目名称），如 MySQL 协议、Arrow Flight SQL</p>
     * @param string $Description <p>连接方式说明文案，描述该接入方式适用的场景</p>
     * @param string $Address <p>连接地址，格式为 {VIP}:{端口}，如 10.0.15.25:3306。未开启（closed）或开启中（opening）时为空字符串</p>
     * @param string $Status <p>开通状态。取值：closed-未开启、opening-开启中（已提交开通，云巢尚未完成绑定）、opened-已开启</p>
     * @param string $StatusDesc <p>开通状态中文描述，与 Status 对应：未开启 / 开启中 / 已开启</p>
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

        if (array_key_exists("Title",$param) and $param["Title"] !== null) {
            $this->Title = $param["Title"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Address",$param) and $param["Address"] !== null) {
            $this->Address = $param["Address"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StatusDesc",$param) and $param["StatusDesc"] !== null) {
            $this->StatusDesc = $param["StatusDesc"];
        }
    }
}
