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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AddShellScriptTask请求参数结构体
 *
 * @method string getInstanceId() 获取<p>集群实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>集群实例ID</p>
 * @method array getHostUUIDList() 获取<p>执行脚本的节点UUID列表</p>
 * @method void setHostUUIDList(array $HostUUIDList) 设置<p>执行脚本的节点UUID列表</p>
 * @method string getCustomTaskName() 获取<p>任务名</p>
 * @method void setCustomTaskName(string $CustomTaskName) 设置<p>任务名</p>
 * @method array getShellFileList() 获取<p>脚本描述信息</p>
 * @method void setShellFileList(array $ShellFileList) 设置<p>脚本描述信息</p>
 * @method integer getTimeOut() 获取<p>单节点的任务超时时间</p>
 * @method void setTimeOut(integer $TimeOut) 设置<p>单节点的任务超时时间</p>
 * @method Cycle getCycle() 获取<p>周期任务设置</p>
 * @method void setCycle(Cycle $Cycle) 设置<p>周期任务设置</p>
 * @method string getStartDate() 获取<p>周期开始时间</p>
 * @method void setStartDate(string $StartDate) 设置<p>周期开始时间</p>
 * @method string getEndDate() 获取<p>周期结束时间</p>
 * @method void setEndDate(string $EndDate) 设置<p>周期结束时间</p>
 * @method integer getExecuteType() 获取<p>周期任务/单次任务</p><p>枚举值：</p><ul><li>0： 单次任务</li><li>1： 周期任务</li></ul>
 * @method void setExecuteType(integer $ExecuteType) 设置<p>周期任务/单次任务</p><p>枚举值：</p><ul><li>0： 单次任务</li><li>1： 周期任务</li></ul>
 */
class AddShellScriptTaskRequest extends AbstractModel
{
    /**
     * @var string <p>集群实例ID</p>
     */
    public $InstanceId;

    /**
     * @var array <p>执行脚本的节点UUID列表</p>
     */
    public $HostUUIDList;

    /**
     * @var string <p>任务名</p>
     */
    public $CustomTaskName;

    /**
     * @var array <p>脚本描述信息</p>
     */
    public $ShellFileList;

    /**
     * @var integer <p>单节点的任务超时时间</p>
     */
    public $TimeOut;

    /**
     * @var Cycle <p>周期任务设置</p>
     */
    public $Cycle;

    /**
     * @var string <p>周期开始时间</p>
     */
    public $StartDate;

    /**
     * @var string <p>周期结束时间</p>
     */
    public $EndDate;

    /**
     * @var integer <p>周期任务/单次任务</p><p>枚举值：</p><ul><li>0： 单次任务</li><li>1： 周期任务</li></ul>
     */
    public $ExecuteType;

    /**
     * @param string $InstanceId <p>集群实例ID</p>
     * @param array $HostUUIDList <p>执行脚本的节点UUID列表</p>
     * @param string $CustomTaskName <p>任务名</p>
     * @param array $ShellFileList <p>脚本描述信息</p>
     * @param integer $TimeOut <p>单节点的任务超时时间</p>
     * @param Cycle $Cycle <p>周期任务设置</p>
     * @param string $StartDate <p>周期开始时间</p>
     * @param string $EndDate <p>周期结束时间</p>
     * @param integer $ExecuteType <p>周期任务/单次任务</p><p>枚举值：</p><ul><li>0： 单次任务</li><li>1： 周期任务</li></ul>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("HostUUIDList",$param) and $param["HostUUIDList"] !== null) {
            $this->HostUUIDList = $param["HostUUIDList"];
        }

        if (array_key_exists("CustomTaskName",$param) and $param["CustomTaskName"] !== null) {
            $this->CustomTaskName = $param["CustomTaskName"];
        }

        if (array_key_exists("ShellFileList",$param) and $param["ShellFileList"] !== null) {
            $this->ShellFileList = [];
            foreach ($param["ShellFileList"] as $key => $value){
                $obj = new PreExecuteFileSettings();
                $obj->deserialize($value);
                array_push($this->ShellFileList, $obj);
            }
        }

        if (array_key_exists("TimeOut",$param) and $param["TimeOut"] !== null) {
            $this->TimeOut = $param["TimeOut"];
        }

        if (array_key_exists("Cycle",$param) and $param["Cycle"] !== null) {
            $this->Cycle = new Cycle();
            $this->Cycle->deserialize($param["Cycle"]);
        }

        if (array_key_exists("StartDate",$param) and $param["StartDate"] !== null) {
            $this->StartDate = $param["StartDate"];
        }

        if (array_key_exists("EndDate",$param) and $param["EndDate"] !== null) {
            $this->EndDate = $param["EndDate"];
        }

        if (array_key_exists("ExecuteType",$param) and $param["ExecuteType"] !== null) {
            $this->ExecuteType = $param["ExecuteType"];
        }
    }
}
