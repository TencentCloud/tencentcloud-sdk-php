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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAuthUsers请求参数结构体
 *
 * @method string getEnvId() 获取<p>环境id</p>
 * @method void setEnvId(string $EnvId) 设置<p>环境id</p>
 * @method integer getPageNumber() 获取<p>页码，从 1 开始。不传默认为 1，最小值为 1。</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>页码，从 1 开始。不传默认为 1，最小值为 1。</p>
 * @method integer getPageSize() 获取<p>每页条数。不传默认为 50，取值范围 1~1000。</p>
 * @method void setPageSize(integer $PageSize) 设置<p>每页条数。不传默认为 50，取值范围 1~1000。</p>
 * @method string getFilter() 获取<p>模糊匹配串，命中邮箱(email LIKE '%Filter%')或用户资料中的全名(user_metadata.full_name ILIKE '%Filter%')。不传则不过滤。</p>
 * @method void setFilter(string $Filter) 设置<p>模糊匹配串，命中邮箱(email LIKE '%Filter%')或用户资料中的全名(user_metadata.full_name ILIKE '%Filter%')。不传则不过滤。</p>
 */
class DescribeAuthUsersRequest extends AbstractModel
{
    /**
     * @var string <p>环境id</p>
     */
    public $EnvId;

    /**
     * @var integer <p>页码，从 1 开始。不传默认为 1，最小值为 1。</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>每页条数。不传默认为 50，取值范围 1~1000。</p>
     */
    public $PageSize;

    /**
     * @var string <p>模糊匹配串，命中邮箱(email LIKE '%Filter%')或用户资料中的全名(user_metadata.full_name ILIKE '%Filter%')。不传则不过滤。</p>
     */
    public $Filter;

    /**
     * @param string $EnvId <p>环境id</p>
     * @param integer $PageNumber <p>页码，从 1 开始。不传默认为 1，最小值为 1。</p>
     * @param integer $PageSize <p>每页条数。不传默认为 50，取值范围 1~1000。</p>
     * @param string $Filter <p>模糊匹配串，命中邮箱(email LIKE '%Filter%')或用户资料中的全名(user_metadata.full_name ILIKE '%Filter%')。不传则不过滤。</p>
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
        if (array_key_exists("EnvId",$param) and $param["EnvId"] !== null) {
            $this->EnvId = $param["EnvId"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $this->Filter = $param["Filter"];
        }
    }
}
