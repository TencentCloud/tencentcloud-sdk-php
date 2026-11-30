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
 * DescribeVulFixRecommendList请求参数结构体
 *
 * @method array getVulIds() 获取<p>当前待修复的漏洞ID列表。仅在传入 1 个漏洞ID时进行推荐</p>
 * @method void setVulIds(array $VulIds) 设置<p>当前待修复的漏洞ID列表。仅在传入 1 个漏洞ID时进行推荐</p>
 * @method array getInstanceIds() 获取<p>用户在修复弹窗中已选中的主机实例ID列表。<br>推荐结果严格限制在该资产范围内。<br>取值范围：[1, 500]，超出返回参数错误</p>
 * @method void setInstanceIds(array $InstanceIds) 设置<p>用户在修复弹窗中已选中的主机实例ID列表。<br>推荐结果严格限制在该资产范围内。<br>取值范围：[1, 500]，超出返回参数错误</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method integer getOffset() 获取<p>分页偏移量<br>取值范围：[0, +∞)<br>默认值：0</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移量<br>取值范围：[0, +∞)<br>默认值：0</p>
 * @method integer getLimit() 获取<p>每页返回数量<br>取值范围：[1, 100]<br>默认值：10</p>
 * @method void setLimit(integer $Limit) 设置<p>每页返回数量<br>取值范围：[1, 100]<br>默认值：10</p>
 */
class DescribeVulFixRecommendListRequest extends AbstractModel
{
    /**
     * @var array <p>当前待修复的漏洞ID列表。仅在传入 1 个漏洞ID时进行推荐</p>
     */
    public $VulIds;

    /**
     * @var array <p>用户在修复弹窗中已选中的主机实例ID列表。<br>推荐结果严格限制在该资产范围内。<br>取值范围：[1, 500]，超出返回参数错误</p>
     */
    public $InstanceIds;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var integer <p>分页偏移量<br>取值范围：[0, +∞)<br>默认值：0</p>
     */
    public $Offset;

    /**
     * @var integer <p>每页返回数量<br>取值范围：[1, 100]<br>默认值：10</p>
     */
    public $Limit;

    /**
     * @param array $VulIds <p>当前待修复的漏洞ID列表。仅在传入 1 个漏洞ID时进行推荐</p>
     * @param array $InstanceIds <p>用户在修复弹窗中已选中的主机实例ID列表。<br>推荐结果严格限制在该资产范围内。<br>取值范围：[1, 500]，超出返回参数错误</p>
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param integer $Offset <p>分页偏移量<br>取值范围：[0, +∞)<br>默认值：0</p>
     * @param integer $Limit <p>每页返回数量<br>取值范围：[1, 100]<br>默认值：10</p>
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
        if (array_key_exists("VulIds",$param) and $param["VulIds"] !== null) {
            $this->VulIds = $param["VulIds"];
        }

        if (array_key_exists("InstanceIds",$param) and $param["InstanceIds"] !== null) {
            $this->InstanceIds = $param["InstanceIds"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
