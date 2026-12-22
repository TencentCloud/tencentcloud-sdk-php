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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAgentRunModePolicy请求参数结构体
 *
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method integer getAdvanceOffset() 获取<p>安全优先偏移量，默认 0</p>
 * @method void setAdvanceOffset(integer $AdvanceOffset) 设置<p>安全优先偏移量，默认 0</p>
 * @method integer getAdvanceLimit() 获取<p>安全优先分页大小，默认 20，最大 100</p>
 * @method void setAdvanceLimit(integer $AdvanceLimit) 设置<p>安全优先分页大小，默认 20，最大 100</p>
 * @method string getAdvanceKeyword() 获取<p>按安全优先机器的实例 ID、实例名、内网 IP 或公网 IP 模糊搜索</p>
 * @method void setAdvanceKeyword(string $AdvanceKeyword) 设置<p>按安全优先机器的实例 ID、实例名、内网 IP 或公网 IP 模糊搜索</p>
 * @method integer getCustomOffset() 获取<p>自定义偏移量，默认 0</p>
 * @method void setCustomOffset(integer $CustomOffset) 设置<p>自定义偏移量，默认 0</p>
 * @method integer getCustomLimit() 获取<p>自定义分页大小，默认 20，最大 100</p>
 * @method void setCustomLimit(integer $CustomLimit) 设置<p>自定义分页大小，默认 20，最大 100</p>
 * @method string getCustomKeyword() 获取<p>按自定义机器的实例 ID、实例名、内网 IP 或公网 IP 模糊搜索</p>
 * @method void setCustomKeyword(string $CustomKeyword) 设置<p>按自定义机器的实例 ID、实例名、内网 IP 或公网 IP 模糊搜索</p>
 * @method integer getBasicOffset() 获取<p>业务优先偏移量，默认 0</p>
 * @method void setBasicOffset(integer $BasicOffset) 设置<p>业务优先偏移量，默认 0</p>
 * @method integer getBasicLimit() 获取<p>业务优先页大小，默认 20，最大 100</p>
 * @method void setBasicLimit(integer $BasicLimit) 设置<p>业务优先页大小，默认 20，最大 100</p>
 * @method array getBasicFilters() 获取<p>过滤条件数组（多个 Filter 间是 AND 关系；同 Filter 多 Values 是 OR 关系）</p>
 * @method void setBasicFilters(array $BasicFilters) 设置<p>过滤条件数组（多个 Filter 间是 AND 关系；同 Filter 多 Values 是 OR 关系）</p>
 */
class DescribeAgentRunModePolicyRequest extends AbstractModel
{
    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var integer <p>安全优先偏移量，默认 0</p>
     */
    public $AdvanceOffset;

    /**
     * @var integer <p>安全优先分页大小，默认 20，最大 100</p>
     */
    public $AdvanceLimit;

    /**
     * @var string <p>按安全优先机器的实例 ID、实例名、内网 IP 或公网 IP 模糊搜索</p>
     */
    public $AdvanceKeyword;

    /**
     * @var integer <p>自定义偏移量，默认 0</p>
     */
    public $CustomOffset;

    /**
     * @var integer <p>自定义分页大小，默认 20，最大 100</p>
     */
    public $CustomLimit;

    /**
     * @var string <p>按自定义机器的实例 ID、实例名、内网 IP 或公网 IP 模糊搜索</p>
     */
    public $CustomKeyword;

    /**
     * @var integer <p>业务优先偏移量，默认 0</p>
     */
    public $BasicOffset;

    /**
     * @var integer <p>业务优先页大小，默认 20，最大 100</p>
     */
    public $BasicLimit;

    /**
     * @var array <p>过滤条件数组（多个 Filter 间是 AND 关系；同 Filter 多 Values 是 OR 关系）</p>
     */
    public $BasicFilters;

    /**
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param integer $AdvanceOffset <p>安全优先偏移量，默认 0</p>
     * @param integer $AdvanceLimit <p>安全优先分页大小，默认 20，最大 100</p>
     * @param string $AdvanceKeyword <p>按安全优先机器的实例 ID、实例名、内网 IP 或公网 IP 模糊搜索</p>
     * @param integer $CustomOffset <p>自定义偏移量，默认 0</p>
     * @param integer $CustomLimit <p>自定义分页大小，默认 20，最大 100</p>
     * @param string $CustomKeyword <p>按自定义机器的实例 ID、实例名、内网 IP 或公网 IP 模糊搜索</p>
     * @param integer $BasicOffset <p>业务优先偏移量，默认 0</p>
     * @param integer $BasicLimit <p>业务优先页大小，默认 20，最大 100</p>
     * @param array $BasicFilters <p>过滤条件数组（多个 Filter 间是 AND 关系；同 Filter 多 Values 是 OR 关系）</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("AdvanceOffset",$param) and $param["AdvanceOffset"] !== null) {
            $this->AdvanceOffset = $param["AdvanceOffset"];
        }

        if (array_key_exists("AdvanceLimit",$param) and $param["AdvanceLimit"] !== null) {
            $this->AdvanceLimit = $param["AdvanceLimit"];
        }

        if (array_key_exists("AdvanceKeyword",$param) and $param["AdvanceKeyword"] !== null) {
            $this->AdvanceKeyword = $param["AdvanceKeyword"];
        }

        if (array_key_exists("CustomOffset",$param) and $param["CustomOffset"] !== null) {
            $this->CustomOffset = $param["CustomOffset"];
        }

        if (array_key_exists("CustomLimit",$param) and $param["CustomLimit"] !== null) {
            $this->CustomLimit = $param["CustomLimit"];
        }

        if (array_key_exists("CustomKeyword",$param) and $param["CustomKeyword"] !== null) {
            $this->CustomKeyword = $param["CustomKeyword"];
        }

        if (array_key_exists("BasicOffset",$param) and $param["BasicOffset"] !== null) {
            $this->BasicOffset = $param["BasicOffset"];
        }

        if (array_key_exists("BasicLimit",$param) and $param["BasicLimit"] !== null) {
            $this->BasicLimit = $param["BasicLimit"];
        }

        if (array_key_exists("BasicFilters",$param) and $param["BasicFilters"] !== null) {
            $this->BasicFilters = [];
            foreach ($param["BasicFilters"] as $key => $value){
                $obj = new Filters();
                $obj->deserialize($value);
                array_push($this->BasicFilters, $obj);
            }
        }
    }
}
