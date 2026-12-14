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
 * 运维任务信息
 *
 * @method integer getId() 获取<p>运维任务主键ID</p>
 * @method void setId(integer $Id) 设置<p>运维任务主键ID</p>
 * @method string getOperationId() 获取<p>运维任务ID</p>
 * @method void setOperationId(string $OperationId) 设置<p>运维任务ID</p>
 * @method string getName() 获取<p>运维任务名称</p>
 * @method void setName(string $Name) 设置<p>运维任务名称</p>
 * @method string getUserName() 获取<p>创建用户</p>
 * @method void setUserName(string $UserName) 设置<p>创建用户</p>
 * @method string getRealName() 获取<p>运维人员姓名</p>
 * @method void setRealName(string $RealName) 设置<p>运维人员姓名</p>
 * @method integer getType() 获取<p>任务类型，1 - 手工执行任务， 2 - 周期性任务</p>
 * @method void setType(integer $Type) 设置<p>任务类型，1 - 手工执行任务， 2 - 周期性任务</p>
 * @method integer getPeriod() 获取<p>周期性任务执行间隔时间</p><p>单位：天</p>
 * @method void setPeriod(integer $Period) 设置<p>周期性任务执行间隔时间</p><p>单位：天</p>
 * @method string getNextTime() 获取<p>下次执行时间</p>
 * @method void setNextTime(string $NextTime) 设置<p>下次执行时间</p>
 * @method string getFirstTime() 获取<p>首次执行时间</p>
 * @method void setFirstTime(string $FirstTime) 设置<p>首次执行时间</p>
 */
class OperationTask extends AbstractModel
{
    /**
     * @var integer <p>运维任务主键ID</p>
     */
    public $Id;

    /**
     * @var string <p>运维任务ID</p>
     */
    public $OperationId;

    /**
     * @var string <p>运维任务名称</p>
     */
    public $Name;

    /**
     * @var string <p>创建用户</p>
     */
    public $UserName;

    /**
     * @var string <p>运维人员姓名</p>
     */
    public $RealName;

    /**
     * @var integer <p>任务类型，1 - 手工执行任务， 2 - 周期性任务</p>
     */
    public $Type;

    /**
     * @var integer <p>周期性任务执行间隔时间</p><p>单位：天</p>
     */
    public $Period;

    /**
     * @var string <p>下次执行时间</p>
     */
    public $NextTime;

    /**
     * @var string <p>首次执行时间</p>
     */
    public $FirstTime;

    /**
     * @param integer $Id <p>运维任务主键ID</p>
     * @param string $OperationId <p>运维任务ID</p>
     * @param string $Name <p>运维任务名称</p>
     * @param string $UserName <p>创建用户</p>
     * @param string $RealName <p>运维人员姓名</p>
     * @param integer $Type <p>任务类型，1 - 手工执行任务， 2 - 周期性任务</p>
     * @param integer $Period <p>周期性任务执行间隔时间</p><p>单位：天</p>
     * @param string $NextTime <p>下次执行时间</p>
     * @param string $FirstTime <p>首次执行时间</p>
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

        if (array_key_exists("OperationId",$param) and $param["OperationId"] !== null) {
            $this->OperationId = $param["OperationId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("RealName",$param) and $param["RealName"] !== null) {
            $this->RealName = $param["RealName"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Period",$param) and $param["Period"] !== null) {
            $this->Period = $param["Period"];
        }

        if (array_key_exists("NextTime",$param) and $param["NextTime"] !== null) {
            $this->NextTime = $param["NextTime"];
        }

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }
    }
}
