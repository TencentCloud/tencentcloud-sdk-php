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
 * AI 网关模型分时计价时段
 *
 * @method integer getPeriodIndex() 获取<p>时段序号，取值范围 1～10；在同一 <code>TimePeriods</code> 数组内必须从 1 连续编号。</p><p>取值范围：[1, 10]</p>
 * @method void setPeriodIndex(integer $PeriodIndex) 设置<p>时段序号，取值范围 1～10；在同一 <code>TimePeriods</code> 数组内必须从 1 连续编号。</p><p>取值范围：[1, 10]</p>
 * @method string getPeriodName() 获取<p>计费时段展示名称，允许不同时段使用相同名称。</p>
 * @method void setPeriodName(string $PeriodName) 设置<p>计费时段展示名称，允许不同时段使用相同名称。</p>
 * @method string getApplicableDay() 获取<p>适用日：<code>Everyday</code>（每天）、<code>Weekday</code>（周一至周五）或 <code>Weekend</code>（周六、周日）。按请求时间戳和实例时区判定。</p><p>枚举值：</p><ul><li>Everyday： 每天</li><li>Weekday： 工作日</li><li>Weekend： 周末</li></ul>
 * @method void setApplicableDay(string $ApplicableDay) 设置<p>适用日：<code>Everyday</code>（每天）、<code>Weekday</code>（周一至周五）或 <code>Weekend</code>（周六、周日）。按请求时间戳和实例时区判定。</p><p>枚举值：</p><ul><li>Everyday： 每天</li><li>Weekday： 工作日</li><li>Weekend： 周末</li></ul>
 * @method string getStartTime() 获取<p>网关实例所在时区的开始时间，严格使用 <code>HH:MM</code> 格式，取值范围 <code>00:00</code>～<code>23:59</code>，包含该边界。</p><p>参数格式：HH:MM</p>
 * @method void setStartTime(string $StartTime) 设置<p>网关实例所在时区的开始时间，严格使用 <code>HH:MM</code> 格式，取值范围 <code>00:00</code>～<code>23:59</code>，包含该边界。</p><p>参数格式：HH:MM</p>
 * @method string getEndTime() 获取<p>网关实例所在时区的结束时间，严格使用 <code>HH:MM</code> 格式，取值范围 <code>00:00</code>～<code>23:59</code>，不包含该边界；<code>00:00</code>～<code>00:00</code> 表示全天，其他相同起止时间非法，早于开始时间表示跨零点。</p><p>参数格式：HH:MM</p>
 * @method void setEndTime(string $EndTime) 设置<p>网关实例所在时区的结束时间，严格使用 <code>HH:MM</code> 格式，取值范围 <code>00:00</code>～<code>23:59</code>，不包含该边界；<code>00:00</code>～<code>00:00</code> 表示全天，其他相同起止时间非法，早于开始时间表示跨零点。</p><p>参数格式：HH:MM</p>
 * @method string getInputPrice() 获取<p>模型输入单价</p>
 * @method void setInputPrice(string $InputPrice) 设置<p>模型输入单价</p>
 * @method string getOutputPrice() 获取<p>模型输出单价</p>
 * @method void setOutputPrice(string $OutputPrice) 设置<p>模型输出单价</p>
 * @method string getCachedInputPrice() 获取<p>缓存命中模型输入单价</p>
 * @method void setCachedInputPrice(string $CachedInputPrice) 设置<p>缓存命中模型输入单价</p>
 */
class AIGWModelPriceTimePeriodItem extends AbstractModel
{
    /**
     * @var integer <p>时段序号，取值范围 1～10；在同一 <code>TimePeriods</code> 数组内必须从 1 连续编号。</p><p>取值范围：[1, 10]</p>
     */
    public $PeriodIndex;

    /**
     * @var string <p>计费时段展示名称，允许不同时段使用相同名称。</p>
     */
    public $PeriodName;

    /**
     * @var string <p>适用日：<code>Everyday</code>（每天）、<code>Weekday</code>（周一至周五）或 <code>Weekend</code>（周六、周日）。按请求时间戳和实例时区判定。</p><p>枚举值：</p><ul><li>Everyday： 每天</li><li>Weekday： 工作日</li><li>Weekend： 周末</li></ul>
     */
    public $ApplicableDay;

    /**
     * @var string <p>网关实例所在时区的开始时间，严格使用 <code>HH:MM</code> 格式，取值范围 <code>00:00</code>～<code>23:59</code>，包含该边界。</p><p>参数格式：HH:MM</p>
     */
    public $StartTime;

    /**
     * @var string <p>网关实例所在时区的结束时间，严格使用 <code>HH:MM</code> 格式，取值范围 <code>00:00</code>～<code>23:59</code>，不包含该边界；<code>00:00</code>～<code>00:00</code> 表示全天，其他相同起止时间非法，早于开始时间表示跨零点。</p><p>参数格式：HH:MM</p>
     */
    public $EndTime;

    /**
     * @var string <p>模型输入单价</p>
     */
    public $InputPrice;

    /**
     * @var string <p>模型输出单价</p>
     */
    public $OutputPrice;

    /**
     * @var string <p>缓存命中模型输入单价</p>
     */
    public $CachedInputPrice;

    /**
     * @param integer $PeriodIndex <p>时段序号，取值范围 1～10；在同一 <code>TimePeriods</code> 数组内必须从 1 连续编号。</p><p>取值范围：[1, 10]</p>
     * @param string $PeriodName <p>计费时段展示名称，允许不同时段使用相同名称。</p>
     * @param string $ApplicableDay <p>适用日：<code>Everyday</code>（每天）、<code>Weekday</code>（周一至周五）或 <code>Weekend</code>（周六、周日）。按请求时间戳和实例时区判定。</p><p>枚举值：</p><ul><li>Everyday： 每天</li><li>Weekday： 工作日</li><li>Weekend： 周末</li></ul>
     * @param string $StartTime <p>网关实例所在时区的开始时间，严格使用 <code>HH:MM</code> 格式，取值范围 <code>00:00</code>～<code>23:59</code>，包含该边界。</p><p>参数格式：HH:MM</p>
     * @param string $EndTime <p>网关实例所在时区的结束时间，严格使用 <code>HH:MM</code> 格式，取值范围 <code>00:00</code>～<code>23:59</code>，不包含该边界；<code>00:00</code>～<code>00:00</code> 表示全天，其他相同起止时间非法，早于开始时间表示跨零点。</p><p>参数格式：HH:MM</p>
     * @param string $InputPrice <p>模型输入单价</p>
     * @param string $OutputPrice <p>模型输出单价</p>
     * @param string $CachedInputPrice <p>缓存命中模型输入单价</p>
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
        if (array_key_exists("PeriodIndex",$param) and $param["PeriodIndex"] !== null) {
            $this->PeriodIndex = $param["PeriodIndex"];
        }

        if (array_key_exists("PeriodName",$param) and $param["PeriodName"] !== null) {
            $this->PeriodName = $param["PeriodName"];
        }

        if (array_key_exists("ApplicableDay",$param) and $param["ApplicableDay"] !== null) {
            $this->ApplicableDay = $param["ApplicableDay"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("InputPrice",$param) and $param["InputPrice"] !== null) {
            $this->InputPrice = $param["InputPrice"];
        }

        if (array_key_exists("OutputPrice",$param) and $param["OutputPrice"] !== null) {
            $this->OutputPrice = $param["OutputPrice"];
        }

        if (array_key_exists("CachedInputPrice",$param) and $param["CachedInputPrice"] !== null) {
            $this->CachedInputPrice = $param["CachedInputPrice"];
        }
    }
}
