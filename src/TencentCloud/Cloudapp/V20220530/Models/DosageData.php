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
namespace TencentCloud\Cloudapp\V20220530\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 按量计费推量数据
 *
 * @method string getDosageId() 获取<p>用量唯一ID，用来标识唯一一条用量</p>
 * @method void setDosageId(string $DosageId) 设置<p>用量唯一ID，用来标识唯一一条用量</p>
 * @method integer getDosage() 获取<p>用量值（长整型数值）。需要小数数值时，可按用量单位缩放(小时-&gt;秒)，或者按10^8放大。dosage&gt;=0</p>
 * @method void setDosage(integer $Dosage) 设置<p>用量值（长整型数值）。需要小数数值时，可按用量单位缩放(小时-&gt;秒)，或者按10^8放大。dosage&gt;=0</p>
 * @method string getStartTime() 获取<p>开始时间，格式固定为：yyyy-MM-dd HH:mm:ss。以北京时间为时区。</p>
 * @method void setStartTime(string $StartTime) 设置<p>开始时间，格式固定为：yyyy-MM-dd HH:mm:ss。以北京时间为时区。</p>
 * @method string getEndTime() 获取<p>结束时间，格式固定为：yyyy-MM-dd HH:mm:ss。以北京时间为时区。</p><p>如果是时长类型用量，Dosage取值需和 EndTime、StartTime的间隔时间保持一致，即满足 Dosage = EndTime - StartTime。EndTime不能低于计量的时间窗口</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束时间，格式固定为：yyyy-MM-dd HH:mm:ss。以北京时间为时区。</p><p>如果是时长类型用量，Dosage取值需和 EndTime、StartTime的间隔时间保持一致，即满足 Dosage = EndTime - StartTime。EndTime不能低于计量的时间窗口</p>
 * @method array getAttributes() 获取<p>推量数据属性</p>
 * @method void setAttributes(array $Attributes) 设置<p>推量数据属性</p>
 */
class DosageData extends AbstractModel
{
    /**
     * @var string <p>用量唯一ID，用来标识唯一一条用量</p>
     */
    public $DosageId;

    /**
     * @var integer <p>用量值（长整型数值）。需要小数数值时，可按用量单位缩放(小时-&gt;秒)，或者按10^8放大。dosage&gt;=0</p>
     */
    public $Dosage;

    /**
     * @var string <p>开始时间，格式固定为：yyyy-MM-dd HH:mm:ss。以北京时间为时区。</p>
     */
    public $StartTime;

    /**
     * @var string <p>结束时间，格式固定为：yyyy-MM-dd HH:mm:ss。以北京时间为时区。</p><p>如果是时长类型用量，Dosage取值需和 EndTime、StartTime的间隔时间保持一致，即满足 Dosage = EndTime - StartTime。EndTime不能低于计量的时间窗口</p>
     */
    public $EndTime;

    /**
     * @var array <p>推量数据属性</p>
     */
    public $Attributes;

    /**
     * @param string $DosageId <p>用量唯一ID，用来标识唯一一条用量</p>
     * @param integer $Dosage <p>用量值（长整型数值）。需要小数数值时，可按用量单位缩放(小时-&gt;秒)，或者按10^8放大。dosage&gt;=0</p>
     * @param string $StartTime <p>开始时间，格式固定为：yyyy-MM-dd HH:mm:ss。以北京时间为时区。</p>
     * @param string $EndTime <p>结束时间，格式固定为：yyyy-MM-dd HH:mm:ss。以北京时间为时区。</p><p>如果是时长类型用量，Dosage取值需和 EndTime、StartTime的间隔时间保持一致，即满足 Dosage = EndTime - StartTime。EndTime不能低于计量的时间窗口</p>
     * @param array $Attributes <p>推量数据属性</p>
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
        if (array_key_exists("DosageId",$param) and $param["DosageId"] !== null) {
            $this->DosageId = $param["DosageId"];
        }

        if (array_key_exists("Dosage",$param) and $param["Dosage"] !== null) {
            $this->Dosage = $param["Dosage"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Attributes",$param) and $param["Attributes"] !== null) {
            $this->Attributes = [];
            foreach ($param["Attributes"] as $key => $value){
                $obj = new DosageAttribute();
                $obj->deserialize($value);
                array_push($this->Attributes, $obj);
            }
        }
    }
}
