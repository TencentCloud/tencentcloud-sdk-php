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
 * ModifyLogAnalysisStoreRegion请求参数结构体
 *
 * @method string getStoreRegion() 获取<p>存储地域</p>
 * @method void setStoreRegion(string $StoreRegion) 设置<p>存储地域</p>
 * @method boolean getCleanHistoryLog() 获取<p>是否清理历史数据</p>
 * @method void setCleanHistoryLog(boolean $CleanHistoryLog) 设置<p>是否清理历史数据</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 */
class ModifyLogAnalysisStoreRegionRequest extends AbstractModel
{
    /**
     * @var string <p>存储地域</p>
     */
    public $StoreRegion;

    /**
     * @var boolean <p>是否清理历史数据</p>
     */
    public $CleanHistoryLog;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @param string $StoreRegion <p>存储地域</p>
     * @param boolean $CleanHistoryLog <p>是否清理历史数据</p>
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
        if (array_key_exists("StoreRegion",$param) and $param["StoreRegion"] !== null) {
            $this->StoreRegion = $param["StoreRegion"];
        }

        if (array_key_exists("CleanHistoryLog",$param) and $param["CleanHistoryLog"] !== null) {
            $this->CleanHistoryLog = $param["CleanHistoryLog"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
