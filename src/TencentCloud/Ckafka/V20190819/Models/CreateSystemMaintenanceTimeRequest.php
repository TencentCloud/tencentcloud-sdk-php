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
namespace TencentCloud\Ckafka\V20190819\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateSystemMaintenanceTime请求参数结构体
 *
 * @method string getInstanceId() 获取<p>ckafka集群实例Id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>ckafka集群实例Id</p>
 * @method integer getDuration() 获取<p>持续维护时长，1-24小时</p>
 * @method void setDuration(integer $Duration) 设置<p>持续维护时长，1-24小时</p>
 * @method array getWeek() 获取<p>维护时长，第一位表示周一，0表示不维护，1表示维护</p>
 * @method void setWeek(array $Week) 设置<p>维护时长，第一位表示周一，0表示不维护，1表示维护</p>
 * @method string getStartTime() 获取<p>每天维护窗口打开时间</p>
 * @method void setStartTime(string $StartTime) 设置<p>每天维护窗口打开时间</p>
 */
class CreateSystemMaintenanceTimeRequest extends AbstractModel
{
    /**
     * @var string <p>ckafka集群实例Id</p>
     */
    public $InstanceId;

    /**
     * @var integer <p>持续维护时长，1-24小时</p>
     */
    public $Duration;

    /**
     * @var array <p>维护时长，第一位表示周一，0表示不维护，1表示维护</p>
     */
    public $Week;

    /**
     * @var string <p>每天维护窗口打开时间</p>
     */
    public $StartTime;

    /**
     * @param string $InstanceId <p>ckafka集群实例Id</p>
     * @param integer $Duration <p>持续维护时长，1-24小时</p>
     * @param array $Week <p>维护时长，第一位表示周一，0表示不维护，1表示维护</p>
     * @param string $StartTime <p>每天维护窗口打开时间</p>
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

        if (array_key_exists("Duration",$param) and $param["Duration"] !== null) {
            $this->Duration = $param["Duration"];
        }

        if (array_key_exists("Week",$param) and $param["Week"] !== null) {
            $this->Week = $param["Week"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }
    }
}
