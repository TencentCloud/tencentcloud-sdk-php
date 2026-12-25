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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CVM纳管前的预检查结果
 *
 * @method string getCVMInstanceId() 获取<p>CVM节点ID</p>
 * @method void setCVMInstanceId(string $CVMInstanceId) 设置<p>CVM节点ID</p>
 * @method boolean getValid() 获取<p>是否能被纳管，为true时RejectedInfo为空，为false的时候需要展示RejectedInfo中的信息</p>
 * @method void setValid(boolean $Valid) 设置<p>是否能被纳管，为true时RejectedInfo为空，为false的时候需要展示RejectedInfo中的信息</p>
 * @method array getRejectedInfo() 获取<p>被拒绝纳管的原因</p>
 * @method void setRejectedInfo(array $RejectedInfo) 设置<p>被拒绝纳管的原因</p>
 */
class PrecheckResult extends AbstractModel
{
    /**
     * @var string <p>CVM节点ID</p>
     */
    public $CVMInstanceId;

    /**
     * @var boolean <p>是否能被纳管，为true时RejectedInfo为空，为false的时候需要展示RejectedInfo中的信息</p>
     */
    public $Valid;

    /**
     * @var array <p>被拒绝纳管的原因</p>
     */
    public $RejectedInfo;

    /**
     * @param string $CVMInstanceId <p>CVM节点ID</p>
     * @param boolean $Valid <p>是否能被纳管，为true时RejectedInfo为空，为false的时候需要展示RejectedInfo中的信息</p>
     * @param array $RejectedInfo <p>被拒绝纳管的原因</p>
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
        if (array_key_exists("CVMInstanceId",$param) and $param["CVMInstanceId"] !== null) {
            $this->CVMInstanceId = $param["CVMInstanceId"];
        }

        if (array_key_exists("Valid",$param) and $param["Valid"] !== null) {
            $this->Valid = $param["Valid"];
        }

        if (array_key_exists("RejectedInfo",$param) and $param["RejectedInfo"] !== null) {
            $this->RejectedInfo = [];
            foreach ($param["RejectedInfo"] as $key => $value){
                $obj = new RejectedInfo();
                $obj->deserialize($value);
                array_push($this->RejectedInfo, $obj);
            }
        }
    }
}
