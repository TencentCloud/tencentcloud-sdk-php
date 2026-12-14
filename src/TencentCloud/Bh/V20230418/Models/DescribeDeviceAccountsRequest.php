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
namespace TencentCloud\Bh\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeDeviceAccounts请求参数结构体
 *
 * @method array getIdSet() 获取<p>主机账号ID集合，非必需，如果使用IdSet则忽略其他过滤参数</p>
 * @method void setIdSet(array $IdSet) 设置<p>主机账号ID集合，非必需，如果使用IdSet则忽略其他过滤参数</p>
 * @method string getAccount() 获取<p>主机账号名</p><p>模糊查询，不能单独出现，必须与入参 DeviceId 一起提交</p>
 * @method void setAccount(string $Account) 设置<p>主机账号名</p><p>模糊查询，不能单独出现，必须与入参 DeviceId 一起提交</p>
 * @method integer getDeviceId() 获取<p>主机ID，未使用IdSet时必须携带</p>
 * @method void setDeviceId(integer $DeviceId) 设置<p>主机ID，未使用IdSet时必须携带</p>
 * @method integer getOffset() 获取<p>分页偏移位置，默认值为0</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移位置，默认值为0</p>
 * @method integer getLimit() 获取<p>每页条目数量，默认20</p>
 * @method void setLimit(integer $Limit) 设置<p>每页条目数量，默认20</p>
 */
class DescribeDeviceAccountsRequest extends AbstractModel
{
    /**
     * @var array <p>主机账号ID集合，非必需，如果使用IdSet则忽略其他过滤参数</p>
     */
    public $IdSet;

    /**
     * @var string <p>主机账号名</p><p>模糊查询，不能单独出现，必须与入参 DeviceId 一起提交</p>
     */
    public $Account;

    /**
     * @var integer <p>主机ID，未使用IdSet时必须携带</p>
     */
    public $DeviceId;

    /**
     * @var integer <p>分页偏移位置，默认值为0</p>
     */
    public $Offset;

    /**
     * @var integer <p>每页条目数量，默认20</p>
     */
    public $Limit;

    /**
     * @param array $IdSet <p>主机账号ID集合，非必需，如果使用IdSet则忽略其他过滤参数</p>
     * @param string $Account <p>主机账号名</p><p>模糊查询，不能单独出现，必须与入参 DeviceId 一起提交</p>
     * @param integer $DeviceId <p>主机ID，未使用IdSet时必须携带</p>
     * @param integer $Offset <p>分页偏移位置，默认值为0</p>
     * @param integer $Limit <p>每页条目数量，默认20</p>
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
        if (array_key_exists("IdSet",$param) and $param["IdSet"] !== null) {
            $this->IdSet = $param["IdSet"];
        }

        if (array_key_exists("Account",$param) and $param["Account"] !== null) {
            $this->Account = $param["Account"];
        }

        if (array_key_exists("DeviceId",$param) and $param["DeviceId"] !== null) {
            $this->DeviceId = $param["DeviceId"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
