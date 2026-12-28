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
 * DescribeClusterDefendQuotaInfo请求参数结构体
 *
 * @method array getAppIDList() 获取待开启防护集群所属账号 AppID 列表。最多为当前账号可访问的成员账号数，重复值自动去重，不能包含 0，必须在当前账号可访问的成员范围内；不传时取 MemberId 对应的成员账号（未传 MemberId 时为当前登录账号）。可通过 DescribeClusterListV2 接口返回项中的 AppID 字段获取。
 * @method void setAppIDList(array $AppIDList) 设置待开启防护集群所属账号 AppID 列表。最多为当前账号可访问的成员账号数，重复值自动去重，不能包含 0，必须在当前账号可访问的成员范围内；不传时取 MemberId 对应的成员账号（未传 MemberId 时为当前登录账号）。可通过 DescribeClusterListV2 接口返回项中的 AppID 字段获取。
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 */
class DescribeClusterDefendQuotaInfoRequest extends AbstractModel
{
    /**
     * @var array 待开启防护集群所属账号 AppID 列表。最多为当前账号可访问的成员账号数，重复值自动去重，不能包含 0，必须在当前账号可访问的成员范围内；不传时取 MemberId 对应的成员账号（未传 MemberId 时为当前登录账号）。可通过 DescribeClusterListV2 接口返回项中的 AppID 字段获取。
     */
    public $AppIDList;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @param array $AppIDList 待开启防护集群所属账号 AppID 列表。最多为当前账号可访问的成员账号数，重复值自动去重，不能包含 0，必须在当前账号可访问的成员范围内；不传时取 MemberId 对应的成员账号（未传 MemberId 时为当前登录账号）。可通过 DescribeClusterListV2 接口返回项中的 AppID 字段获取。
     * @param array $MemberId <p>集团账号的成员id</p>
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
        if (array_key_exists("AppIDList",$param) and $param["AppIDList"] !== null) {
            $this->AppIDList = $param["AppIDList"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
