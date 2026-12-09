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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 单个时间窗规则
 *
 * @method string getName() 获取<p>时间窗规则名称。</p>
 * @method void setName(string $Name) 设置<p>时间窗规则名称。</p>
 * @method integer getPriority() 获取<p>时间窗规则优先级，未指定时按 100 处理。</p>
 * @method void setPriority(integer $Priority) 设置<p>时间窗规则优先级，未指定时按 100 处理。</p>
 * @method array getWeekdays() 获取<p>生效星期列表，1 表示周一，7 表示周日。</p>
 * @method void setWeekdays(array $Weekdays) 设置<p>生效星期列表，1 表示周一，7 表示周日。</p>
 * @method string getStartTime() 获取<p>规则开始时间，格式 HH:mm。</p>
 * @method void setStartTime(string $StartTime) 设置<p>规则开始时间，格式 HH:mm。</p>
 * @method string getEndTime() 获取<p>规则结束时间，格式 HH:mm。</p>
 * @method void setEndTime(string $EndTime) 设置<p>规则结束时间，格式 HH:mm。</p>
 * @method boolean getCurrentHit() 获取<p>只读；按网关时区计算当前是否命中规则，请求传入时忽略。</p>
 * @method void setCurrentHit(boolean $CurrentHit) 设置<p>只读；按网关时区计算当前是否命中规则，请求传入时忽略。</p>
 */
class AIGWTimeWindowRule extends AbstractModel
{
    /**
     * @var string <p>时间窗规则名称。</p>
     */
    public $Name;

    /**
     * @var integer <p>时间窗规则优先级，未指定时按 100 处理。</p>
     */
    public $Priority;

    /**
     * @var array <p>生效星期列表，1 表示周一，7 表示周日。</p>
     */
    public $Weekdays;

    /**
     * @var string <p>规则开始时间，格式 HH:mm。</p>
     */
    public $StartTime;

    /**
     * @var string <p>规则结束时间，格式 HH:mm。</p>
     */
    public $EndTime;

    /**
     * @var boolean <p>只读；按网关时区计算当前是否命中规则，请求传入时忽略。</p>
     */
    public $CurrentHit;

    /**
     * @param string $Name <p>时间窗规则名称。</p>
     * @param integer $Priority <p>时间窗规则优先级，未指定时按 100 处理。</p>
     * @param array $Weekdays <p>生效星期列表，1 表示周一，7 表示周日。</p>
     * @param string $StartTime <p>规则开始时间，格式 HH:mm。</p>
     * @param string $EndTime <p>规则结束时间，格式 HH:mm。</p>
     * @param boolean $CurrentHit <p>只读；按网关时区计算当前是否命中规则，请求传入时忽略。</p>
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

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }

        if (array_key_exists("Weekdays",$param) and $param["Weekdays"] !== null) {
            $this->Weekdays = $param["Weekdays"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("CurrentHit",$param) and $param["CurrentHit"] !== null) {
            $this->CurrentHit = $param["CurrentHit"];
        }
    }
}
