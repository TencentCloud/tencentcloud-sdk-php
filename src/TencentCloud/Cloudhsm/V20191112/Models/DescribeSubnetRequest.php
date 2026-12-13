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
namespace TencentCloud\Cloudhsm\V20191112\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeSubnet请求参数结构体
 *
 * @method integer getLimit() 获取<p>返回数量。Limit需要在[1, 100]之间。</p>
 * @method void setLimit(integer $Limit) 设置<p>返回数量。Limit需要在[1, 100]之间。</p>
 * @method integer getOffset() 获取<p>偏移量。偏移量最小为0。</p>
 * @method void setOffset(integer $Offset) 设置<p>偏移量。偏移量最小为0。</p>
 * @method string getVpcId() 获取<p>VpcId，可通过查询私有网络列表接口 DescribeVpc 获取或在vpc控制台查看。</p>
 * @method void setVpcId(string $VpcId) 设置<p>VpcId，可通过查询私有网络列表接口 DescribeVpc 获取或在vpc控制台查看。</p>
 * @method string getSearchWord() 获取<p>过滤条件</p>
 * @method void setSearchWord(string $SearchWord) 设置<p>过滤条件</p>
 */
class DescribeSubnetRequest extends AbstractModel
{
    /**
     * @var integer <p>返回数量。Limit需要在[1, 100]之间。</p>
     */
    public $Limit;

    /**
     * @var integer <p>偏移量。偏移量最小为0。</p>
     */
    public $Offset;

    /**
     * @var string <p>VpcId，可通过查询私有网络列表接口 DescribeVpc 获取或在vpc控制台查看。</p>
     */
    public $VpcId;

    /**
     * @var string <p>过滤条件</p>
     */
    public $SearchWord;

    /**
     * @param integer $Limit <p>返回数量。Limit需要在[1, 100]之间。</p>
     * @param integer $Offset <p>偏移量。偏移量最小为0。</p>
     * @param string $VpcId <p>VpcId，可通过查询私有网络列表接口 DescribeVpc 获取或在vpc控制台查看。</p>
     * @param string $SearchWord <p>过滤条件</p>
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
        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SearchWord",$param) and $param["SearchWord"] !== null) {
            $this->SearchWord = $param["SearchWord"];
        }
    }
}
