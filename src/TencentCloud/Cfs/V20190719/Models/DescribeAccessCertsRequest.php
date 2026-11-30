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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAccessCerts请求参数结构体
 *
 * @method string getCertDesc() 获取<p>访问凭证描述</p>
 * @method void setCertDesc(string $CertDesc) 设置<p>访问凭证描述</p>
 * @method array getCertIds() 获取<p>访问凭证ID列表</p>
 * @method void setCertIds(array $CertIds) 设置<p>访问凭证ID列表</p>
 * @method integer getOffset() 获取<p>起始位置</p>
 * @method void setOffset(integer $Offset) 设置<p>起始位置</p>
 * @method integer getLimit() 获取<p>长度</p>
 * @method void setLimit(integer $Limit) 设置<p>长度</p>
 */
class DescribeAccessCertsRequest extends AbstractModel
{
    /**
     * @var string <p>访问凭证描述</p>
     */
    public $CertDesc;

    /**
     * @var array <p>访问凭证ID列表</p>
     */
    public $CertIds;

    /**
     * @var integer <p>起始位置</p>
     */
    public $Offset;

    /**
     * @var integer <p>长度</p>
     */
    public $Limit;

    /**
     * @param string $CertDesc <p>访问凭证描述</p>
     * @param array $CertIds <p>访问凭证ID列表</p>
     * @param integer $Offset <p>起始位置</p>
     * @param integer $Limit <p>长度</p>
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
        if (array_key_exists("CertDesc",$param) and $param["CertDesc"] !== null) {
            $this->CertDesc = $param["CertDesc"];
        }

        if (array_key_exists("CertIds",$param) and $param["CertIds"] !== null) {
            $this->CertIds = $param["CertIds"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
