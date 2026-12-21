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
namespace TencentCloud\Cwp\V20180228\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateVulFix请求参数结构体
 *
 * @method array getCreateVulFixTaskQuuids() 获取<p>漏洞对应要修复的主机列表</p>
 * @method void setCreateVulFixTaskQuuids(array $CreateVulFixTaskQuuids) 设置<p>漏洞对应要修复的主机列表</p>
 * @method integer getSaveDays() 获取<p>快照保存天数，  0 天表示不创建快照。24小时没有快照的主机必须要创建快照才能修复</p>
 * @method void setSaveDays(integer $SaveDays) 设置<p>快照保存天数，  0 天表示不创建快照。24小时没有快照的主机必须要创建快照才能修复</p>
 * @method string getSnapshotName() 获取<p>快照名称</p>
 * @method void setSnapshotName(string $SnapshotName) 设置<p>快照名称</p>
 * @method array getSnapshotExceptionQuuids() 获取<p>主机跳过快照并直接修复</p>
 * @method void setSnapshotExceptionQuuids(array $SnapshotExceptionQuuids) 设置<p>主机跳过快照并直接修复</p>
 */
class CreateVulFixRequest extends AbstractModel
{
    /**
     * @var array <p>漏洞对应要修复的主机列表</p>
     */
    public $CreateVulFixTaskQuuids;

    /**
     * @var integer <p>快照保存天数，  0 天表示不创建快照。24小时没有快照的主机必须要创建快照才能修复</p>
     */
    public $SaveDays;

    /**
     * @var string <p>快照名称</p>
     */
    public $SnapshotName;

    /**
     * @var array <p>主机跳过快照并直接修复</p>
     */
    public $SnapshotExceptionQuuids;

    /**
     * @param array $CreateVulFixTaskQuuids <p>漏洞对应要修复的主机列表</p>
     * @param integer $SaveDays <p>快照保存天数，  0 天表示不创建快照。24小时没有快照的主机必须要创建快照才能修复</p>
     * @param string $SnapshotName <p>快照名称</p>
     * @param array $SnapshotExceptionQuuids <p>主机跳过快照并直接修复</p>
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
        if (array_key_exists("CreateVulFixTaskQuuids",$param) and $param["CreateVulFixTaskQuuids"] !== null) {
            $this->CreateVulFixTaskQuuids = [];
            foreach ($param["CreateVulFixTaskQuuids"] as $key => $value){
                $obj = new CreateVulFixTaskQuuids();
                $obj->deserialize($value);
                array_push($this->CreateVulFixTaskQuuids, $obj);
            }
        }

        if (array_key_exists("SaveDays",$param) and $param["SaveDays"] !== null) {
            $this->SaveDays = $param["SaveDays"];
        }

        if (array_key_exists("SnapshotName",$param) and $param["SnapshotName"] !== null) {
            $this->SnapshotName = $param["SnapshotName"];
        }

        if (array_key_exists("SnapshotExceptionQuuids",$param) and $param["SnapshotExceptionQuuids"] !== null) {
            $this->SnapshotExceptionQuuids = $param["SnapshotExceptionQuuids"];
        }
    }
}
