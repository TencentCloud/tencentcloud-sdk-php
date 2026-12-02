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
namespace TencentCloud\Cloudaudit\V20190319\Models;
use TencentCloud\Common\AbstractModel;

/**
 * LookUpEvents请求参数结构体
 *
 * @method integer getStartTime() 获取<p>开始时间</p>
 * @method void setStartTime(integer $StartTime) 设置<p>开始时间</p>
 * @method integer getEndTime() 获取<p>结束时间</p>
 * @method void setEndTime(integer $EndTime) 设置<p>结束时间</p>
 * @method array getLookupAttributes() 获取<p>检索条件</p>
 * @method void setLookupAttributes(array $LookupAttributes) 设置<p>检索条件</p>
 * @method string getNextToken() 获取<p>查看更多日志的凭证</p>
 * @method void setNextToken(string $NextToken) 设置<p>查看更多日志的凭证</p>
 * @method integer getMaxResults() 获取<p>返回日志的最大条数</p>
 * @method void setMaxResults(integer $MaxResults) 设置<p>返回日志的最大条数</p>
 * @method string getMode() 获取<p>操作审计模式，有效值：standard | quick，其中standard是标准模式，quick是极速模式。默认为标准模式</p>
 * @method void setMode(string $Mode) 设置<p>操作审计模式，有效值：standard | quick，其中standard是标准模式，quick是极速模式。默认为标准模式</p>
 */
class LookUpEventsRequest extends AbstractModel
{
    /**
     * @var integer <p>开始时间</p>
     */
    public $StartTime;

    /**
     * @var integer <p>结束时间</p>
     */
    public $EndTime;

    /**
     * @var array <p>检索条件</p>
     */
    public $LookupAttributes;

    /**
     * @var string <p>查看更多日志的凭证</p>
     */
    public $NextToken;

    /**
     * @var integer <p>返回日志的最大条数</p>
     */
    public $MaxResults;

    /**
     * @var string <p>操作审计模式，有效值：standard | quick，其中standard是标准模式，quick是极速模式。默认为标准模式</p>
     */
    public $Mode;

    /**
     * @param integer $StartTime <p>开始时间</p>
     * @param integer $EndTime <p>结束时间</p>
     * @param array $LookupAttributes <p>检索条件</p>
     * @param string $NextToken <p>查看更多日志的凭证</p>
     * @param integer $MaxResults <p>返回日志的最大条数</p>
     * @param string $Mode <p>操作审计模式，有效值：standard | quick，其中standard是标准模式，quick是极速模式。默认为标准模式</p>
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
        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("LookupAttributes",$param) and $param["LookupAttributes"] !== null) {
            $this->LookupAttributes = [];
            foreach ($param["LookupAttributes"] as $key => $value){
                $obj = new LookupAttribute();
                $obj->deserialize($value);
                array_push($this->LookupAttributes, $obj);
            }
        }

        if (array_key_exists("NextToken",$param) and $param["NextToken"] !== null) {
            $this->NextToken = $param["NextToken"];
        }

        if (array_key_exists("MaxResults",$param) and $param["MaxResults"] !== null) {
            $this->MaxResults = $param["MaxResults"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }
    }
}
