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
 * DescribeUserSecurityLakeInfoList返回参数结构体
 *
 * @method array getList() 获取账号安全湖列表
 * @method void setList(array $List) 设置账号安全湖列表
 * @method integer getSelectedLogIngestion() 获取已勾选账号日志接入量
 * @method void setSelectedLogIngestion(integer $SelectedLogIngestion) 设置已勾选账号日志接入量
 * @method integer getSelectedLogStorage() 获取已勾选账号日志存储量
 * @method void setSelectedLogStorage(integer $SelectedLogStorage) 设置已勾选账号日志存储量
 * @method integer getCount() 获取安全湖数量
 * @method void setCount(integer $Count) 设置安全湖数量
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeUserSecurityLakeInfoListResponse extends AbstractModel
{
    /**
     * @var array 账号安全湖列表
     */
    public $List;

    /**
     * @var integer 已勾选账号日志接入量
     */
    public $SelectedLogIngestion;

    /**
     * @var integer 已勾选账号日志存储量
     */
    public $SelectedLogStorage;

    /**
     * @var integer 安全湖数量
     */
    public $Count;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $List 账号安全湖列表
     * @param integer $SelectedLogIngestion 已勾选账号日志接入量
     * @param integer $SelectedLogStorage 已勾选账号日志存储量
     * @param integer $Count 安全湖数量
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("List",$param) and $param["List"] !== null) {
            $this->List = [];
            foreach ($param["List"] as $key => $value){
                $obj = new UserSecurityLakeInfo();
                $obj->deserialize($value);
                array_push($this->List, $obj);
            }
        }

        if (array_key_exists("SelectedLogIngestion",$param) and $param["SelectedLogIngestion"] !== null) {
            $this->SelectedLogIngestion = $param["SelectedLogIngestion"];
        }

        if (array_key_exists("SelectedLogStorage",$param) and $param["SelectedLogStorage"] !== null) {
            $this->SelectedLogStorage = $param["SelectedLogStorage"];
        }

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
